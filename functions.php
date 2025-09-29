<?php
require_once 'config.php';

function fetchAll($sql, $params = []) {
  global $pdo;
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll();
}

function execStmt($sql, $params = []) {
  global $pdo;
  $stmt = $pdo->prepare($sql);
  return $stmt->execute($params);
}
