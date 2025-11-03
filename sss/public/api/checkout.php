<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($d,$s=200){http_response_code($s);echo json_encode($d);exit;}
function require_post_csrf(){ if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST') json_response(['error'=>'Method Not Allowed'],405);
  $t=$_SERVER['HTTP_X_CSRF_TOKEN']??''; if(!$t||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$t)) json_response(['error'=>'Invalid CSRF'],419);}
function require_supervisor(){ if(!in_array($_SESSION['role']??'', ['SUPERVISOR','ADMIN'], true)) json_response(['error'=>'Forbidden'],403); }
function body_json(){ $raw=file_get_contents('php://input')?:''; $d=json_decode($raw,true); return is_array($d)?$d:[]; }

require_post_csrf();
require_supervisor();

$data = body_json();
$visit_id = (int)($data['visit_id'] ?? 0);
if ($visit_id<=0) json_response(['error'=>'visit_id required'],422);

$st = pdo()->prepare("SELECT checkin_time, checkout_time FROM visits WHERE visit_id = ?");
$st->execute([$visit_id]);
$row = $st->fetch();
if (!$row) json_response(['error'=>'Visit not found'],404);
if (empty($row['checkin_time'])) json_response(['error'=>'Check-in not recorded'],409);
if (!empty($row['checkout_time'])) json_response(['error'=>'Already checked out'],409);

$u = pdo()->prepare("UPDATE visits SET checkout_time = NOW(), handled_by_supervisor_id = COALESCE(handled_by_supervisor_id, ?) WHERE visit_id = ?");
$u->execute([(int)($_SESSION['user_id'] ?? 0), $visit_id]);

json_response(['ok'=>true,'visit_id'=>$visit_id,'checkout_time'=>date('c')]);
