<?php require 'includes/config.php';
require 'includes/auth.php';
login_required();

$uid=$_SESSION['user_id'];
if($_SESSION['role']==='farmer'){
    $s=$pdo->prepare('SELECT COUNT(*) FROM products WHERE farmer_id=?');
    $s->execute([$uid]);
    $a=$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM offers o JOIN products p ON p.id=o.product_id WHERE p.farmer_id=? AND o.status='pending'");
    $s->execute([$uid]);
    $b=$s->fetchColumn();
    $s=$pdo->prepare('SELECT COUNT(*) FROM orders WHERE farmer_id=?');
    $s->execute([$uid]);
    $c=$s->fetchColumn();
    }else{$s=$pdo->query("SELECT COUNT(*) FROM products WHERE availability_status IN('available','low_stock')");
    $a=$s->fetchColumn();
    $s=$pdo->prepare("SELECT COUNT(*) FROM offers WHERE buyer_id=? AND status='pending'");
    $s->execute([$uid]);
    $b=$s->fetchColumn();
    $s=$pdo->prepare('SELECT COUNT(*) FROM orders WHERE buyer_id=?');
    $s->execute([$uid]);
    $c=$s->fetchColumn();
    }
    
    $s=$pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');
    $s->execute([$uid]);
    $n=$s->fetchColumn();
    $page_title='Dashboard';
    require 'includes/header.php';?><div class="dash"><h1>Welcome, <?=e($_SESSION['name'])?></h1><p><?=ucfirst(e($_SESSION['role']))?> dashboard</p></div><?php if($_SESSION['role']==='farmer'):?><div class="alert info"><b>Simple farmer mode:</b> Use Add Product → Buyer Offers → Orders. A local cooperative or agent can assist farmers who are not comfortable with technology.</div><div class="quick"><a href="add_product.php">🌾 Add Product</a><a href="products.php">📦 My Products</a><a href="farmer_offers.php">🤝 Buyer Offers</a><a href="orders.php">🚚 Orders</a><a href="messages.php">💬 Messages</a><a href="notifications.php">🔔 <?=$n?> Notifications</a></div><?php else:?><div class="quick"><a href="marketplace.php">🛒 Marketplace</a><a href="my_offers.php">🤝 My Offers</a><a href="orders.php">📦 Orders</a><a href="notifications.php">🔔 <?=$n?> Notifications</a><a href="messages.php">💬 Messages</a></div><?php endif;?><br><div class="grid"><div class="card"><h3>Products</h3><div class="stats"><?=$a?></div></div><div class="card"><h3>Offers</h3><div class="stats"><?=$b?></div></div><div class="card"><h3>Orders</h3><div class="stats"><?=$c?></div></div></div><?php require 'includes/footer.php';?>
