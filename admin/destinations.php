<<<<<<< HEAD

<?php
require_once __DIR__ . '/_guard.php';

$msg = '';
$editDestination = null;

// Update destination
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $img = trim($_POST['image_url'] ?? '');
    $best = trim($_POST['best_time'] ?? '');
    $cat = (int)($_POST['category_id'] ?? 0);

    if ($id && $name && $country && $desc) {
        $s = $pdo->prepare(
            'UPDATE destinations SET category_id=?, name=?, country=?,
             description=?, image_url=?, best_time=? WHERE id=?'
        );
        $s->execute([$cat ?: null, $name, $country, $desc, $img, $best, $id]);

        header('Location: destinations.php?updated=1');
        exit;
    }

    $msg = 'Please complete all required fields.';
}

// Add or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['update'])) {

    if (isset($_POST['delete'])) {
        $s = $pdo->prepare('DELETE FROM destinations WHERE id=?');
        $s->execute([(int)$_POST['id']]);

        header('Location: destinations.php?deleted=1');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $img = trim($_POST['image_url'] ?? '');
    $best = trim($_POST['best_time'] ?? '');
    $cat = (int)($_POST['category_id'] ?? 0);

    if ($name && $country && $desc) {
        $s = $pdo->prepare(
            'INSERT INTO destinations
            (category_id,name,country,description,image_url,best_time)
            VALUES (?,?,?,?,?,?)'
        );
        $s->execute([$cat ?: null,$name,$country,$desc,$img,$best]);

        header('Location: destinations.php?added=1');
        exit;
    }

    $msg = 'Please complete all required fields.';
}

// Edit record
if (isset($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM destinations WHERE id=?');
    $s->execute([(int)$_GET['edit']]);
    $editDestination = $s->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['added'])) $msg = 'Destination added successfully!';
if (isset($_GET['updated'])) $msg = 'Destination updated successfully!';
if (isset($_GET['deleted'])) $msg = 'Destination deleted successfully!';

$rows = $pdo->query(
    'SELECT d.*,c.name category
     FROM destinations d
     LEFT JOIN categories c ON c.id=d.category_id
     ORDER BY d.id DESC'
)->fetchAll(PDO::FETCH_ASSOC);

$cats = $pdo->query('SELECT id,name FROM categories')->fetchAll(PDO::FETCH_ASSOC);

admin_header('Destination Management');
?>

<style>
.destination-stats {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:22px;
}

.destination-count {
    background:#fff;
    border:1px solid #e8edf3;
    border-radius:12px;
    padding:16px 22px;
    min-width:190px;
}

.destination-count strong {
    display:block;
    font-size:25px;
    color:#14243a;
    margin-top:5px;
}

.destination-table td {vertical-align:middle}

.destination-name {
    font-weight:700;
    color:#253247;
}

.destination-country {
    color:#8490a2;
    font-size:12px;
    margin-top:4px;
}

.category-badge {
    display:inline-block;
    background:#f1f3f8;
    color:#52627b;
    border-radius:20px;
    padding:6px 11px;
    font-size:11px;
    font-weight:700;
}

.destination-actions {
    display:flex;
    gap:7px;
    align-items:center;
}

@media(max-width:600px) {
    .destination-actions {flex-wrap:wrap}
}
</style>

<div class="admin-heading">
    <div>
        <h1>Destinations</h1>
        <p>Manage all travel destinations on Wanderly.</p>
    </div>
    <a href="../index.php" class="btn btn-accent">View Website ↗</a>
</div>

<?php if ($msg): ?>
    <div class="success" style="margin-bottom:20px;">
        <?= e($msg) ?>
    </div>
<?php endif; ?>

<div class="destination-stats">
    <div class="destination-count">
        <span style="color:#8490a2;font-size:12px;">TOTAL DESTINATIONS</span>
        <strong><?= count($rows) ?></strong>
    </div>
</div>

<section class="panel">
    <h2><?= $editDestination ? '✎ Edit Destination' : '+ Add New Destination' ?></h2>
    <p>Enter destination details below.</p>

    <form method="post" class="form-grid">

        <?php if ($editDestination): ?>
            <input type="hidden" name="id" value="<?= (int)$editDestination['id'] ?>">
        <?php endif; ?>

        <input name="name" placeholder="Destination name"
            value="<?= e($editDestination['name'] ?? '') ?>" required>

        <input name="country" placeholder="Country"
            value="<?= e($editDestination['country'] ?? '') ?>" required>

        <select name="category_id">
            <option value="">Select category</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['id'] ?>"
                    <?= isset($editDestination['category_id']) &&
                    (int)$editDestination['category_id'] === (int)$c['id']
                    ? 'selected' : '' ?>>
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input name="best_time" placeholder="Best time to visit"
            value="<?= e($editDestination['best_time'] ?? '') ?>">

        <input class="wide" name="image_url" placeholder="Image URL"
            value="<?= e($editDestination['image_url'] ?? '') ?>">

        <textarea class="wide" name="description"
            placeholder="Destination description" required><?= e($editDestination['description'] ?? '') ?></textarea>

        <div class="wide" style="display:flex;gap:10px;flex-wrap:wrap;">
            <?php if ($editDestination): ?>
                <button type="submit" name="update" class="btn-accent">Save Changes</button>
                <a href="destinations.php" class="btn btn-cancel">Cancel</a>
            <?php else: ?>
                <button type="submit" class="btn-accent">+ Add Destination</button>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="panel">
    <h2>All Destinations</h2>
    <p><?= count($rows) ?> destinations currently listed.</p>

    <div style="overflow-x:auto;">
        <table class="destination-table">
            <thead>
                <tr>
                    <th>Destination</th>
                    <th>Country</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td>
                            <div class="destination-name"><?= e($r['name']) ?></div>
                            <div class="destination-country">ID #<?= (int)$r['id'] ?></div>
                        </td>

                        <td><?= e($r['country']) ?></td>

                        <td>
                            <span class="category-badge">
                                <?= e($r['category'] ?? 'Uncategorized') ?>
                            </span>
                        </td>

                        <td>
                            <div class="destination-actions">
                                <a class="btn btn-edit"
                                   href="destinations.php?edit=<?= (int)$r['id'] ?>">
                                    Edit
                                </a>

                                <form method="post"
                                      onsubmit="return confirm('Delete this destination?')">
                                    <input type="hidden" name="id"
                                           value="<?= (int)$r['id'] ?>">
                                    <button type="submit" name="delete"
                                            class="danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$rows): ?>
                    <tr><td colspan="4">No destinations found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php admin_footer(); ?>
=======
<?php require '_guard.php';$msg='';if($_SERVER['REQUEST_METHOD']==='POST'){if(isset($_POST['delete'])){$s=$pdo->prepare('DELETE FROM destinations WHERE id=?');$s->execute([(int)$_POST['id']]);$msg='Destination deleted.';}else{$name=trim($_POST['name']??'');$country=trim($_POST['country']??'');$desc=trim($_POST['description']??'');$img=trim($_POST['image_url']??'');$best=trim($_POST['best_time']??'');$cat=(int)($_POST['category_id']??0);if($name&&$country&&$desc){$s=$pdo->prepare('INSERT INTO destinations(category_id,name,country,description,image_url,best_time) VALUES(?,?,?,?,?,?)');$s->execute([$cat?:null,$name,$country,$desc,$img,$best]);$msg='Destination added.';}}}$rows=$pdo->query('SELECT d.*,c.name category FROM destinations d LEFT JOIN categories c ON c.id=d.category_id ORDER BY d.id DESC')->fetchAll();$cats=$pdo->query('SELECT id,name FROM categories')->fetchAll();admin_header('Destinations');?><section class="panel"><h2>Add destination</h2><?php if($msg):?><p class="success"><?=e($msg)?></p><?php endif;?><form method="post" class="form-grid"><input name="name" placeholder="Destination name" required><input name="country" placeholder="Country" required><select name="category_id"><option value="">Category</option><?php foreach($cats as $c):?><option value="<?=e($c['id'])?>"><?=e($c['name'])?></option><?php endforeach;?></select><input name="best_time" placeholder="Best time to visit"><input name="image_url" placeholder="Image URL" class="wide"><textarea name="description" placeholder="Description" required class="wide"></textarea><button>Add destination</button></form></section><section class="panel"><h2>Destination list (<?=count($rows)?>)</h2><table><thead><tr><th>Name</th><th>Country</th><th>Category</th><th>Action</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['country'])?></td><td><?=e($r['category']??'—')?></td><td><form method="post" onsubmit="return confirm('Delete this destination?')"><input type="hidden" name="id" value="<?=e($r['id'])?>"><button class="danger" name="delete">Delete</button></form></td></tr><?php endforeach;?></tbody></table></section><?php admin_footer();?>
>>>>>>> origin/main
