<?php
require 'includes/app.php';

session_destroy();
redirect('index.php');
