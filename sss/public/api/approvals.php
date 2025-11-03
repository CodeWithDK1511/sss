<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($d,$s=200){http_response_code($s);echo json_encode($d);exit;}
function require_post_csrf(){ if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST') json_response(['error'=>'Method Not Allowed'],405);
  $t=$_SERVER['HTTP_X_CSRF_TOKEN']??''; if(!$t||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$t)) json_response(['error'=>'Invalid CSRF'],419);}
function require_resident(){ if(($_SESSION['role']??'')!=='RESIDENT'|| empty($_SESSION['resident_id'])) json_response(['error'=>'Forbidden'],403);}
function body_json(){ $raw=file_get_contents('php://input')?:''; $d=json_decode($raw,true); return is_array($d)?$d:[]; }

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  json_response(['error'=>'Method Not Allowed'],405);
}

require_post_csrf();
require_resident();

$data = body_json();
$visit_id = (int)($data['visit_id'] ?? 0);
$decision = strtoupper(trim((string)($data['decision'] ?? '')));
if ($visit_id<=0 || !in_array($decision,['APPROVED','DENIED'],true)) {
  json_response(['error'=>'visit_id and decision(APPROVED|DENIED) required'],422);
}

// Ensure the resident is tied to the flat of this visit
$sql = "SELECT v.visit_id, v.flat_id
        FROM visits v
        WHERE v.visit_id = ?";
$st = pdo()->prepare($sql);
$st->execute([$visit_id]);
$visit = $st->fetch();
if (!$visit) json_response(['error'=>'Visit not found'],404);

$chk = pdo()->prepare("SELECT 1
  FROM flat_residents fr
  WHERE fr.flat_id = ? AND fr.resident_id = ? AND (fr.end_date IS NULL OR fr.end_date >= CURDATE())");
$chk->execute([(int)$visit['flat_id'], (int)$_SESSION['resident_id']]);
if (!$chk->fetch()) json_response(['error'=>'You are not associated with this flat'],403);

$u = pdo()->prepare("UPDATE visits
  SET request_status = ?, approved_by_resident_id = ?, approved_at = NOW()
  WHERE visit_id = ?");
$u->execute([$decision, (int)$_SESSION['resident_id'], $visit_id]);

// Optional: create a notification for status update (if table exists)
try {
  pdo()->prepare("INSERT INTO notifications (resident_id, type, title, message, is_read, created_at)
                  VALUES (?, 'VISIT_STATUS', 'Visit status updated', CONCAT('Visit #', ?, ' is ', ?), 0, NOW())")
      ->execute([(int)$_SESSION['resident_id'], $visit_id, $decision]);
} catch (Throwable $e) {
  // ignore if notifications table not present
}

json_response(['ok'=>true,'visit_id'=>$visit_id,'status'=>$decision]);
