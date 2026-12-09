<?php
require_once __DIR__.'/_admin.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check(); $action=$_POST['action']??'';
 if($action==='delete'){ $id=(int)($_POST['id']??0); $s=$conn->prepare('DELETE FROM products WHERE id=?');$s->bind_param('i',$id);$s->execute();$_SESSION['flash']='Product deleted.'; }
 else {
  $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$desc=trim($_POST['description']??'');$price=filter_var($_POST['price']??null,FILTER_VALIDATE_FLOAT);$stock=filter_var($_POST['stock']??null,FILTER_VALIDATE_INT);$category=trim($_POST['category']??'');$image=basename(trim($_POST['image']??''));
  if($name===''||$price===false||$price<0||$stock===false||$stock<0||$category===''){$_SESSION['flash']='Enter valid product details.';}
  elseif($id){$s=$conn->prepare('UPDATE products SET name=?,description=?,price=?,stock=?,category=?,image=? WHERE id=?');$s->bind_param('ssdissi',$name,$desc,$price,$stock,$category,$image,$id);$s->execute();$_SESSION['flash']='Product updated.';}
  else{$s=$conn->prepare('INSERT INTO products(name,description,price,stock,category,image) VALUES(?,?,?,?,?,?)');$s->bind_param('ssdiss',$name,$desc,$price,$stock,$category,$image);$s->execute();$_SESSION['flash']='Product added.';}
 }
 header('Location: products.php');exit;
}
$edit=null;if(isset($_GET['edit'])){$id=(int)$_GET['edit'];$s=$conn->prepare('SELECT * FROM products WHERE id=?');$s->bind_param('i',$id);$s->execute();$edit=$s->get_result()->fetch_assoc();}
$q=trim($_GET['q']??'');$like='%'.$q.'%';$s=$conn->prepare('SELECT * FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY id DESC');$s->bind_param('ss',$like,$like);$s->execute();$rows=$s->get_result();
admin_header('Product Management');flash_message();
echo '<section class="panel"><h2>'.($edit?'Edit product':'Add product').'</h2><form method="post"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><input type="hidden" name="id" value="'.e($edit['id']??0).'"><input type="hidden" name="action" value="save"><label>Name</label><input name="name" required value="'.e($edit['name']??'').'"><label>Description</label><textarea name="description">'.e($edit['description']??'').'</textarea><label>Price</label><input name="price" type="number" min="0" step=".01" required value="'.e($edit['price']??'').'"><label>Stock</label><input name="stock" type="number" min="0" step="1" required value="'.e($edit['stock']??'0').'"><label>Category</label><input name="category" required value="'.e($edit['category']??'').'"><label>Image filename</label><input name="image" value="'.e($edit['image']??'').'"><button>Save product</button></form></section><section class="panel"><form class="inline" method="get"><input name="q" placeholder="Search products" value="'.e($q).'"><button>Search</button></form><table><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>';
while($r=$rows->fetch_assoc()){echo '<tr><td>'.e($r['name']).'</td><td>'.e($r['category']).'</td><td>Rs. '.e($r['price']).'</td><td>'.e($r['stock']).'</td><td><a class="btn" href="?edit='.(int)$r['id'].'">Edit</a><form method="post" style="display:inline" onsubmit="return confirm(\'Delete this product?\')"><input type="hidden" name="csrf" value="'.e(csrf_token()).'"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="'.(int)$r['id'].'"><button class="danger">Delete</button></form></td></tr>';}
echo '</table></section>';admin_footer();