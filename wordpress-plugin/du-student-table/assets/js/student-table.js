(function () {
	function renderRow( student ) {
		var row = document.createElement( 'tr' );
		[ student.EmployeeId.N, student.Fname.S, student.LName.S, student.LOS.S ].forEach( function ( value ) {
			var cell = document.createElement( 'td' );
			cell.textContent = value;
			row.appendChild( cell );
		} );
		return row;
	}

	function renderError( tbody ) {
		var row = document.createElement( 'tr' );
		var cell = document.createElement( 'td' );
		cell.colSpan = 4;
		cell.textContent = 'Failed to load student data.';
		row.appendChild( cell );
		tbody.appendChild( row );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var root = document.querySelector( '.du-student-table-app' );
		if ( ! root ) {
			return;
		}

		var loading = root.querySelector( '.du-student-table-loading' );
		var tbody = root.querySelector( '.du-student-table tbody' );

		fetch( duStudentTable.apiUrl )
			.then( function ( response ) { return response.json(); } )
			.then( function ( data ) {
				var persons = data.Items || [];
				persons.forEach( function ( student ) {
					tbody.appendChild( renderRow( student ) );
				} );
			} )
			.catch( function ( error ) {
				renderError( tbody );
				console.error( 'DU Student Table: failed to fetch students', error );
			} )
			.finally( function () {
				loading.style.display = 'none';
			} );
	} );
})();
