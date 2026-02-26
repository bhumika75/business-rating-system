<?php
include '../db.php';

$result = $conn->query("
    SELECT b.*, 
    (SELECT IFNULL(AVG(rating),0) FROM ratings WHERE business_id=b.id) as avg_rating 
    FROM businesses b
");

while($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['address'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['email'] ?></td>
    <td>
        <div class="avg-rating rating-click"
            data-score="<?= $row['avg_rating'] ?>"
            data-id="<?= $row['id'] ?>"
            style="cursor:pointer;">
        </div>
    </td>
    <td>
    <button class="btn btn-sm btn-warning editBtn" 
        data-id="<?= $row['id'] ?>">
        Edit
    </button>

    <button class="btn btn-sm btn-danger deleteBtn" 
        data-id="<?= $row['id'] ?>">
        Delete
    </button>
</td>
</tr>
<?php } ?>