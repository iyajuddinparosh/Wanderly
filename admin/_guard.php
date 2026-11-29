<?php
require_once __DIR__.'/../includes/config.php';
if(!logged_in()){header('Location: ../auth/login.php');exit;}
if(($_SESSION['role']??'user')!=='admin'){http_response_code(403);exit('403 Forbidden — administrator access required.');}
function admin_header($title){?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> · Wanderly Admin</title><link rel="stylesheet" href="/wanderly/assets/css/admin.css"></head><body><aside class="sidebar"><a class="brand" href="/wanderly/index.php">✦ wanderly</a><small>ADMIN CONSOLE</small><nav><a href="index.php">Overview</a><a href="destinations.php">Destinations</a><a href="users.php">Users</a><a href="content.php">Stories & reviews</a><a href="../index.php">View site</a><a href="../auth/logout.php">Log out</a></nav></aside><main class="main"><header class="top"><span><?=e($title)?></span><span>Admin · <?=e($_SESSION['user_name']??'')?></span></header><?php }
function admin_footer(){?></main></body></html><?php }
