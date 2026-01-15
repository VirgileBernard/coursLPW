<?php
require_once 'AnimalDAO.class.php';

$dao = new AnimalDAO();
$animaux = $dao->getAnimauxBD();
?>
