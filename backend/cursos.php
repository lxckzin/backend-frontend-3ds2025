<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
echo file_get_contents(__DIR__ . "/cursos.json");
