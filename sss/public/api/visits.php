<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($d,$s=200){http_response_code($s);echo json_encode($d);exit;}
function require_role(...$r){ if(!isset($_SESSION['role'])||!in_array($_SESSION['role'],$r,true)) json_response(['error'=>'Forbidden'],403);}

$role = $_SESSION['role'] ?? '';
$q = trim((string)($_GET['q'] ?? ''));
$where=[]; $args=[];
if ($q!==''){ $where[]='(vis.full_name LIKE ? OR v.purpose LIKE ? OR f.flat_number LIKE ?)';
  $args=["%$q%","%$q%","%$q%"]; }

if ($role === 'RESIDENT') {
  $rid = (int)($_SESSION['resident_id'] ?? 0);
  $where[] = 'v.flat_id IN (SELECT fr.flat_id FROM flat_residents fr WHERE fr.resident_id = ? AND (fr.end_date IS NULL OR fr.end_date >= CURDATE()))';
  $args[] = $rid;
} elseif ($role === 'SUPERVISOR') {
  // optional filter by building_id
  if (isset($_GET['building_id'])) { $where[]='f.building_id = ?'; $args[]=(int)$_GET['building_id']; }
} else {
  require_role('ADMIN','SUPERVISOR','RESIDENT');
}

$sql = "SELECT v.visit_id, v.request_status, v.requested_at, v.approved_at, v.checkin_time, v.checkout_time,
               vis.full_name AS visitor_name, vt.name AS visitor_type, f.flat_number, b.name AS building_name
        FROM visits v
        JOIN visitors vis ON vis.visitor_id = v.visitor_id
        JOIN visitor_types vt ON vt.visitor_type_id = vis.visitor_type_id
        JOIN flats f ON f.flat_id = v.flat_id
        JOIN buildings b ON b.building_id = f.building_id";
if ($where) $sql .= ' WHERE '.implode(' AND ',$where);
$sql .= ' ORDER BY v.requested_at DESC LIMIT 300';

$st = pdo()->prepare($sql); $st->execute($args);
json_response(['items'=>$st->fetchAll()]);
