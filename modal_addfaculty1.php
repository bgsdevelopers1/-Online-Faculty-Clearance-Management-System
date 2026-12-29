<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title" id="myModalLabel">Add Faculty</h4>
			</div>
			<form action="admin1.php" method="POST">
				<div class="modal-body">
					<div class="form-group">
						<label>Faculty Id*</label>
						<input type="text" class="form-control" name="facultyId" placeholder="Faculty Id" required>
					</div>
					<div class="form-group">
						<label>First Name*</label>
						<input type="text" class="form-control" name="firstname" placeholder="First Name" required>
					</div>
					<div class="form-group">
						<label>Middle Name</label>
						<input type="text" class="form-control" name="middlename" placeholder="Middle Name">
					</div>
					<div class="form-group">
						<label>Last Name*</label>
						<input type="text" class="form-control" name="lastname" placeholder="Last Name" required>
					</div>
					<div class="form-group">
						<label>Contact Number</label>
						<input type="text" class="form-control" name="contactnumber" placeholder="Contact Number">
					</div>
					<div class="form-group">
						<label>Email</label>
						<input type="email" class="form-control" name="email" placeholder="Email">
					</div>
					<div class="row">
						<div class="col-md-3">
							<label>Designation</label>
							<select name="designation" class="form-control">
								<option value="Permanent">Permanent</option>
								<option value="Parttime">Parttime</option>
							</select>
						</div>
						<div class="col-md-3">
							<label>Department</label>
							<select name="department" class="form-control">
								<option value="COE">COE</option>
								<option value="CIT">CIT</option>
								<option value="SAS">SAS</option>
								<option value="CBMA">CBMA</option>
								<option value="CFAC">CFAC</option>
								<option value="IIT">IIT</option>
							</select>
						</div>
						<div class="col-md-3">
							<label>Campus</label>
							<select name="campus" class="form-control">
								<option value="Talisay">Talisay</option>
								<option value="Alijis">Alijis</option>
								<option value="Fortune Towne">Fortune Towne</option>
								<option value="Binalbagan">Binalbagan</option>
							</select>
						</div>
						<div class="col-md-3">
							<label>Course Program</label>
							<select name="course" class="form-control">
								<option value="BSCE">BSCE</option>
								<option value="BSIT">BSIT</option>
								<option value="BSED">BSED</option>
								<option value="BEED">BEED</option>
								<option value="BSIS">BSIS</option>
								<option value="BSHRM">BSHRM</option>
								<option value="BS Info Tech">BS Info Tech</option>
								<option value="BTTE">BTTE</option>
								<option value="BSA">BSA</option>
								<option value="BSBA">BSBA</option>
								<option value="BSOA">BSOA</option>
								<option value="BSE">BSE</option>
								<option value="BSAccT">BSAccT</option>
								<option value="BSF">BSF</option>
								<option value="BS Crim">BS Crim</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
					<button type="submit" name="add" class="btn btn-primary">Save</button>
				</div>
			</form>
		</div>
	</div>
</div>
