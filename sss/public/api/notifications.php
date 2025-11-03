<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($d,$s=200){http_response_code($s);echo json_encode($d);exit;}
function require_role(...$r){ if(!isset($_SESSION['role'])||!in_array($_SESSION['role'],$r,true)) json_response(['error'=>'Forbidden'],403);}
function require_post_csrf(){ if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST') json_response(['error'=>'Method Not Allowed'],405);
  $t=$_SERVER['HTTP_X_CSRF_TOKEN']??''; if(!$t||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$t)) json_response(['error'=>'Invalid CSRF'],419);}
function body_json(){ $raw=file_get_contents('php://input')?:''; $d=json_decode($raw,true); return is_array($d)?$d:[]; }

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
  // Resident sees own unread first; Admin/Supervisor can pass resident_id
  if (($_SESSION['role'] ?? '') === 'RESIDENT') {
    $rid = (int)($_SESSION['resident_id'] ?? 0);
    if ($rid<=0) json_response(['items'=>[]]);
    $st = pdo()->prepare("SELECT notification_id, type, title, message, is_read, created_at
                          FROM notifications WHERE resident_id = ? AND is_read = 0
                          ORDER BY created_at DESC LIMIT 50");
    $st->execute([$rid]);
    json_response(['items'=>$st->fetchAll()]);
  } else {
    require_role('ADMIN','SUPERVISOR');
    $rid = (int)($_GET['resident_id'] ?? 0);
    if ($rid<=0) json_response(['items'=>[]]);
    $st = pdo()->prepare("SELECT notification_id, type, title, message, is_read, created_at
                          FROM notifications WHERE resident_id = ?
                          ORDER BY created_at DESC LIMIT 100");
    $st->execute([$rid]);
    json_response(['items'=>$st->fetchAll()]);
  }
}

if ($method === 'POST') {
  require_post_csrf();
  $d = body_json();
  $action = $d['action'] ?? '';

  if ($action === 'mark_read') {
    $id = (int)($d['notification_id'] ?? 0);
    if ($id<=0) json_response(['error'=>'notification_id required'],422);

    // Ensure ownership for residents
    if (($_SESSION['role'] ?? '') === 'RESIDENT') {
      pdo()->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND resident_id = ?")
          ->execute([$id,(int)($_SESSION['resident_id'] ?? 0)]);
    } else {
      require_role('ADMIN','SUPERVISOR');
      pdo()->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ?")->execute([$id]);
    }
    json_response(['ok'=>true]);
  }

  json_response(['error'=>'Unknown action'],400);
}

json_response(['error'=>'Not Found'],404);
