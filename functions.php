<?php
function getDischi()
{
    $jsonData = file_get_contents('dischi.json');
    $dischi = json_decode($jsonData, true);
    return $dischi ?: [];
}
