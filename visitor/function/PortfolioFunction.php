<?php
include 'visitor/database/PortfolioFunction.php';

$portfolio = mysqli_query($conn, "SELECT * FROM portfolio_section ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($portfolio);
