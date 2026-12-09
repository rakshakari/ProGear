<?php
require_once __DIR__.'/../db.php';$q=trim($_GET['q']??'');$like='%'.$q.'%';$s=$conn->prepare('SELECT id,name,description,price,image,stock,category FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY name LIMIT 30');$s->bind_param('ss',$like,$like);$s->execute();$data=[];while($r=$s->get_result()->fetch_assoc())$data[]=$r;json_response(['products'=>$data]);
