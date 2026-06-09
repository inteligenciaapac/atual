<?php
require_once 'conexao.php';

$total = $pdo->query("
SELECT COUNT(*) FROM manifestacoes
WHERE YEAR(data_envio)=2026
")->fetchColumn();

$respondidas = $pdo->query("
SELECT COUNT(*) FROM manifestacoes
WHERE status='Respondido'
AND YEAR(data_envio)=2026
")->fetchColumn();

$pendentes = $total - $respondidas;

$denuncias = $pdo->query("
SELECT COUNT(*) FROM manifestacoes
WHERE tipo='Denúncia'
AND YEAR(data_envio)=2026
")->fetchColumn();

$reclamacoes = $pdo->query("
SELECT COUNT(*) FROM manifestacoes
WHERE tipo='Reclamação'
AND YEAR(data_envio)=2026
")->fetchColumn();

$sugestoes = $pdo->query("
SELECT COUNT(*) FROM manifestacoes
WHERE tipo='Sugestão'
AND YEAR(data_envio)=2026
")->fetchColumn();

$elogios = $pdo->query("
SELECT COUNT(*) FROM manifestacoes
WHERE tipo='Elogio'
AND YEAR(data_envio)=2026
")->fetchColumn();
?>