<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // libera para qualquer frontend
echo file_get_contents(__DIR__ . "/alunos.json");
