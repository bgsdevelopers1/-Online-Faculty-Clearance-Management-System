<div class="modal fade" id="edit<?php echo (int) $value['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title" id="myModalLabel">Edit <?php echo e($value['faculty_Fname']); ?> Profile</h4>
			</div>
			<form action="../edit_faculty1.php" method="POST">
				<div class="modal-body">
					<div class="form-group">
						<input value="<?php echo e($value['faculty_id']); ?>" type="hidden" class="form-control" name="facultyId" required>
						<input value="<?php echo (int) $value['id']; ?>" type="hidden" class="form-control" name="id" required>
					</div>
					<div class="form-group">
						<label>First Name*</label>
						<input value="<?php echo e($value['faculty_Fname']); ?>" class="form-control" name="firstname" placeholder="First Name" required>
					</div>
					<div class="form-group">
						<label>Middle Name</label>
						<input value="<?php echo e($value['faculty_Mname']); ?>" class="form-control" name="middlename" placeholder="Middle Name">
					</div>
					<div class="form-group">
						<label>Last Name*</label>
						<input value="<?php echo e($value['faculty_Lname']); ?>" class="form-control" name="lastname" placeholder="Last Name" required>
					</div>
					<div class="form-group">
						<label>Contact Number</label>
						<input value="<?php echo e($value['Contact_num']); ?>" type="text" class="form-control" name="contactnumber" placeholder="Contact Number">
					</div>
					<div class="form-group">
						<label>Email</label>
						<input value="<?php echo e($value['Email']); ?>" type="email" class="form-control" name="email" placeholder="Email">
					</div>
					<div class="row">
						<div class="col-md-4 designation">
							<label>Designation</label>
							<select name="designation" class="form-control">
								<option value="<?php echo e($value['Designation']); ?>"><?php echo e($value['Designation']); ?></option>
								<option value="Permanent">Permanent</option>
								<option value="Parttime">Parttime</option>
							</select>
						</div>
						<div class="col-md-4 department">
							<label>Department</label>
							<select name="department" class="form-control">
								<option value="<?php echo e($value['Department']); ?>"><?php echo e($value['Department']); ?></option>
								<option value="COE">COE</option>
								<option value="CIT">CIT</option>
								<option value="SAS">SAS</option>
								<option value="CBMA">CBMA</option>
								<option value="CFAC">CFAC</option>
								<option value="IIT">IIT</option>
							</select>
						</div>
						<div class="col-md-4">
							<label>Campus</label>
							<select name="campus" class="form-control">
								<option value="<?php echo e($value['Campus']); ?>"><?php echo e($value['Campus']); ?></option>
								<option value="Talisay">Talisay</option>
								<option value="Alijis">Alijis</option>
								<option value="Fortune Towne">Fortune Towne</option>
								<option value="Binalbagan">Binalbagan</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
					<button type="submit" class="btn btn-primary">Save</button>
				</div>
			</form>
		</div>
	</div>
</div>
