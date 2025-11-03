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
  require_role('ADMIN','SUPERVISOR');
  $q = trim((string)($_GET['q'] ?? ''));
  $where=[]; $args=[];
  if ($q!==''){ $where[]='(full_name LIKE ? OR role LIKE ? OR phone LIKE ?)'; $args=["%$q%","%$q%","%$q%"]; }
  $sql = "SELECT staff_id, full_name, role, phone, shift, joined_on, is_active
          FROM staff";
  if ($where) $sql.=' WHERE '.implode(' AND ',$where);
  $sql .= ' ORDER BY full_name ASC LIMIT 200';
  $st = pdo()->prepare($sql); $st->execute($args);
  json_response(['items'=>$st->fetchAll()]);
}

if ($method === 'POST') {
  require_post_csrf();
  require_role('ADMIN','SUPERVISOR');
  $d = body_json();
  $action = $d['action'] ?? 'create';

  if ($action === 'create') {
    $name = trim((string)($d['full_name'] ?? ''));
    $role = trim((string)($d['role'] ?? ''));
    $phone = trim((string)($d['phone'] ?? ''));
    $shift = in_array(($d['shift'] ?? ''), ['MORNING','EVENING','NIGHT'], true) ? $d['shift'] : null;
    if ($name==='' || $role==='') json_response(['error'=>'full_name and role required'],422);
    $st = pdo()->prepare("INSERT INTO staff (full_name, role, phone, shift, joined_on, is_active)
                          VALUES (?,?,?,?, CURDATE(), 1)");
    $st->execute([$name,$role,$phone ?: null,$shift]);
    json_response(['ok'=>true,'staff_id'=>(int)pdo()->lastInsertId()]);
  }

  if ($action === 'set_active') {
    $id = (int)($d['staff_id'] ?? 0);
    $active = (int)!!($d['is_active'] ?? 0);
    if ($id<=0) json_response(['error'=>'staff_id required'],422);
    pdo()->prepare("UPDATE staff SET is_active = ? WHERE staff_id = ?")->execute([$active,$id]);
    json_response(['ok'=>true]);
  }

  json_response(['error'=>'Unknown action'],400);
}

json_response(['error'=>'Not Found'],404);
