<?php 
  $componnet_list    = array(
    'kategori.php', 
    'publikasi.php',
    'berita.php', 
    'pejabat.php',
    'agenda.php',
    'album.php',
    'foto.php',
    'video.php',
    'infografis.php',
    'panorama.php',
    'prestasi.php',
    'pulau.php',
    'privilege.php',
    'aksi.php',
    'user.php',
  );

  $request_parameter = $request[1] ?? '404';
  
  if(!in_array($request_parameter.'.php', $componnet_list)){
      echo 'not found';
      exit();
  } 

  include_once('component/'.$request_parameter.'.php');
?>