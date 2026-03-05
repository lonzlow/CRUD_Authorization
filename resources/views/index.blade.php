{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

{{-- jQuery and DataTables JS --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

{{-- Students Table --}}
<table id="students-table" class="display">
	<thead>
		<tr>
			<th>ID</th>
			<th>First Name</th>
			<th>Last Name</th>
			<th>Email</th>
			<th>Course</th>
			<th>Year Level</th>
			<th>Action</th>
		</tr>
	</thead>
</table>

{{-- Initialize DataTable --}}
<script>
	$(document).ready(function () {
		$('#students-table').DataTable({
			processing: true,
			serverSide: true,
			ajax: "{{ route('students.data') }}",
			columns: [
				{ data: 'id', name: 'id' },
				{ data: 'first_name', name: 'first_name' },
				{ data: 'last_name', name: 'last_name' },
				{ data: 'email', name: 'email' },
				{ data: 'course', name: 'course' },
				{ data: 'year_level', name: 'year_level' },
				{ data: 'action', name: 'action', orderable: false, searchable: false }
			]
		});
	});
</script>
