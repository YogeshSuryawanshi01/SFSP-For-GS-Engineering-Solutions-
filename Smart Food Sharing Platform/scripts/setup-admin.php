<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../includes/bootstrap.php';
$email=$argv[1]??'';
if(!filter_var($email,FILTER_VALIDATE_EMAIL)){fwrite(STDERR,"Usage: php scripts/setup-admin.php admin@example.org\n");exit(1);}
$s=$pdo->prepare('SELECT id FROM users WHERE email=?');$s->execute([$email]);
if($s->fetch()){fwrite(STDERR,"That email is already registered.\n");exit(1);}
fwrite(STDOUT,"Administrator name: ");$name=trim((string)fgets(STDIN));
fwrite(STDOUT,"Choose initial password (at least 14 characters): ");
if(PHP_OS_FAMILY==='Windows'){$password=trim((string)fgets(STDIN));}else{system('stty -echo');$password=trim((string)fgets(STDIN));system('stty echo');fwrite(STDOUT,"\n");}
if(strlen($password)<14){fwrite(STDERR,"Password must be at least 14 characters.\n");exit(1);}
$s=$pdo->prepare('INSERT INTO users(name,email,password_hash,role,verified) VALUES(?,?,?,"admin",1)');$s->execute([$name?:'Platform administrator',$email,password_hash($password,PASSWORD_DEFAULT)]);
fwrite(STDOUT,"Administrator account created. Keep credentials private.\n");
