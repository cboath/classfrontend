<?php
/**
 * Plugin Name: DU Student Table
 * Description: Displays the DU student roster via the [du_student_table] shortcode. Replaces the original React/Material-UI app.
 * Version: 1.0.0
 * Author: DU
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DU_STUDENT_TABLE_VERSION', '1.0.0' );
define( 'DU_STUDENT_TABLE_API_URL', 'https://38bpl6uik6.execute-api.us-east-1.amazonaws.com/NonProd/students' );

function du_student_table_enqueue_assets() {
	wp_enqueue_style(
		'du-student-table',
		plugins_url( 'assets/css/student-table.css', __FILE__ ),
		array(),
		DU_STUDENT_TABLE_VERSION
	);

	wp_enqueue_script(
		'du-student-table',
		plugins_url( 'assets/js/student-table.js', __FILE__ ),
		array(),
		DU_STUDENT_TABLE_VERSION,
		true
	);

	wp_localize_script(
		'du-student-table',
		'duStudentTable',
		array(
			'apiUrl' => DU_STUDENT_TABLE_API_URL,
		)
	);
}

function du_student_table_shortcode() {
	du_student_table_enqueue_assets();

	ob_start();
	?>
	<div class="du-student-table-app">
		<div class="du-student-table-appbar">
			<h1>Teater DU UI</h1>
		</div>
		<div class="du-student-table-card">
			<div class="du-student-table-loading"><div class="du-student-table-progress"></div></div>
			<table class="du-student-table">
				<thead>
					<tr>
						<th>Employee ID</th>
						<th>First Name</th>
						<th>Last Name</th>
						<th>LOS</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'du_student_table', 'du_student_table_shortcode' );
