<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($d,$s=200){http_response_code($s);echo json_encode($d);exit;}
function require_admin(){ if(($_SESSION['role']??'')!=='ADMIN') json_response(['error'=>'Forbidden'],403); }
function require_post_csrf(){ if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST') json_response(['error'=>'Method Not Allowed'],405);
  $t=$_SERVER['HTTP_X_CSRF_TOKEN']??''; if(!$t||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$t)) json_response(['error'=>'Invalid CSRF'],419);}
function body_json(){ $raw=file_get_contents('php://input')?:''; $d=json_decode($raw,true); return is_array($d)?$d:[]; }

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
  require_admin();
  $st = pdo()->query("SELECT building_id, name, address_line1, address_line2, city, state, pincode, total_floors, created_at, updated_at
                      FROM buildings ORDER BY name ASC LIMIT 500");
  json_response(['items'=>$st->fetchAll()]);
}

if ($method === 'POST') {
  require_post_csrf();
  require_admin();
  $d = body_json();
  $action = $d['action'] ?? 'create';

  if ($action === 'create') {
    $name = trim((string)($d['name'] ?? ''));
    if ($name==='') json_response(['error'=>'name required'],422);
    $st = pdo()->prepare("INSERT INTO buildings (name, address_line1, address_line2, city, state, pincode, total_floors, created_at)
                          VALUES (?,?,?,?,?,?,?, NOW())");
    $st->execute([
      $name,
      trim((string)($d['address_line1'] ?? '')) ?: null,
      trim((string)($d['address_line2'] ?? '')) ?: null,
      trim((string)($d['city'] ?? '')) ?: null,
      trim((string)($d['state'] ?? '')) ?: null,
      trim((string)($d['pincode'] ?? '')) ?: null,
      isset($d['total_floors']) ? (int)$d['total_floors'] : null
    ]);
    json_response(['ok'=>true,'building_id'=>(int)pdo()->lastInsertId()]);
  }

  if ($action === 'update') {
    $id = (int)($d['building_id'] ?? 0);
    if ($id<=0) json_response(['error'=>'building_id required'],422);
    $st = pdo()->prepare("UPDATE buildings SET
      name = COALESCE(NULLIF(?,''), name),
      address_line1 = ?,
      address_line2 = ?,
      city = ?,
      state = ?,
      pincode = ?,
      total_floors = ?
      WHERE building_id = ?");
    $st->execute([
      trim((string)($d['name'] ?? '')),
      trim((string)($d['address_line1'] ?? '')) ?: null,
      trim((string)($d['address_line2'] ?? '')) ?: null,
      trim((string)($d['city'] ?? '')) ?: null,
      trim((string)($d['state'] ?? '')) ?: null,
      trim((string)($d['pincode'] ?? '')) ?: null,
      isset($d['total_floors']) ? (int)$d['total_floors'] : null,
      $id
    ]);
    json_response(['ok'=>true]);
  }

  if ($action === 'delete') {
    $id = (int)($d['building_id'] ?? 0);
    if ($id<=0) json_response(['error'=>'building_id required'],422);
    pdo()->prepare("DELETE FROM buildings WHERE building_id = ?")->execute([$id]);
    json_response(['ok'=>true]);
  }

  json_response(['error'=>'Unknown action'],400);
}

json_response(['error'=>'Not Found'],404);
