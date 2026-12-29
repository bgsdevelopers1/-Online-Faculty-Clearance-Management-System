<?php
$userid = (int) ($_SESSION['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['read'])) {
    $idd = (int) ($_POST['aaaa'] ?? 0);
    if ($idd > 0 && $userid > 0) {
        $query = $conn->prepare('UPDATE message SET message_status = 1 WHERE message_id = ? AND id = ?');
        $query->execute([$idd, $userid]);
    }
}

$sql = 'SELECT message.*, designee.designee_name FROM message LEFT JOIN designee ON designee.designee_id = message.designee_id WHERE message.id = ? ORDER BY message.message_id DESC';
$query = $conn->prepare($sql);
$query->execute([$userid]);
$fetch = $query->fetchAll();

foreach ($fetch as $value) { ?>
<div class="modal fade" id="message<?php echo (int) $value['message_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title" id="myModalLabel">Message from <?php echo e($value['designee_name']); ?></h4>
			</div>
			<div class="modal-body">
				<p><?php echo nl2br(e($value['message_content'])); ?></p>
			</div>

			<form method="POST">
				<input type="hidden" name="aaaa" value="<?php echo (int) $value['message_id']; ?>">
				<input type="hidden" name="status" value="<?php echo (int) $value['message_status']; ?>">
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary" name="read">Ok</button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php } ?>
