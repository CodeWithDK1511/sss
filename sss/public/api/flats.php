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
  $b = isset($_GET['building_id']) ? (int)$_GET['building_id'] : 0;
  $sql = "SELECT f.flat_id, f.building_id, b.name AS building_name, f.flat_number, f.floor, f.bedrooms, f.area_sqft, f.status, f.created_at, f.updated_at
          FROM flats f JOIN buildings b ON b.building_id = f.building_id";
  $args=[];
  if ($b>0){ $sql .= ' WHERE f.building_id = ?'; $args[]=$b; }
  $sql .= ' ORDER BY b.name ASC, f.flat_number ASC LIMIT 500';
  $st = pdo()->prepare($sql); $st->execute($args);
  json_response(['items'=>$st->fetchAll()]);
}

if ($method === 'POST') {
  require_post_csrf();
  require_admin();
  $d = body_json();
  $action = $d['action'] ?? 'create';

  if ($action === 'create') {
    $building_id = (int)($d['building_id'] ?? 0);
    $flat_number = trim((string)($d['flat_number'] ?? ''));
    if ($building_id<=0 || $flat_number==='') json_response(['error'=>'building_id and flat_number required'],422);
    $st = pdo()->prepare("INSERT INTO flats (building_id, flat_number, floor, bedrooms, area_sqft, status, created_at)
                          VALUES (?,?,?,?,?, 'VACANT', NOW())");
    $st->execute([
      $building_id,
      $flat_number,
      isset($d['floor']) ? (int)$d['floor'] : null,
      isset($d['bedrooms']) ? (int)$d['bedrooms'] : null,
      isset($d['area_sqft']) ? (int)$d['area_sqft'] : null
    ]);
    json_response(['ok'=>true,'flat_id'=>(int)pdo()->lastInsertId()]);
  }

  if ($action === 'update') {
    $flat_id = (int)($d['flat_id'] ?? 0);
    if ($flat_id<=0) json_response(['error'=>'flat_id required'],422);
    $st = pdo()->prepare("UPDATE flats SET
        flat_number = COALESCE(NULLIF(?,''), flat_number),
        floor = ?,
        bedrooms = ?,
        area_sqft = ?,
        status = COALESCE(?, status)
      WHERE flat_id = ?");
    $status = in_array(($d['status'] ?? ''), ['OCCUPIED','VACANT','UNDER_MAINTENANCE'], true) ? $d['status'] : null;
    $st->execute([
      trim((string)($d['flat_number'] ?? '')),
      isset($d['floor']) ? (int)$d['floor'] : null,
      isset($d['bedrooms']) ? (int)$d['bedrooms'] : null,
      isset($d['area_sqft']) ? (int)$d['area_sqft'] : null,
      $status,
      $flat_id
    ]);
    json_response(['ok'=>true]);
  }

  json_response(['error'=>'Unknown action'],400);
}

json_response(['error'=>'Not Found'],404);
