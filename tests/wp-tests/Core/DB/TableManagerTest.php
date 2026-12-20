<?php namespace EmailLog\Core\DB;

// TODO: Add tests for remaining methods
class TableManagerTest extends \WP_UnitTestCase {
	protected $table_manager;

	public function setUp() {
		parent::setUp();

		$this->table_manager = new TableManager;
	}

	public function test_get_log_table_name() {
		global $wpdb;

		$expected = $wpdb->prefix . 'email_log';
		$actual = $this->table_manager->get_log_table_name();

		$this->assertEquals( $expected, $actual );
	}

	public function test_insert_log_preserves_ipv6_address() {
		global $wpdb;

		$table = $this->table_manager->get_log_table_name();
		$ip    = '2001:0db8:1234:5678:abcd:ef01:192.168.100.100';

		$this->table_manager->insert_log( array(
			'to_email'    => 'recipient@example.org',
			'subject'     => 'IPv6 test',
			'message'     => 'Test',
			'headers'     => '',
			'attachments' => '',
			'sent_date'   => current_time( 'mysql' ),
			'ip_address'  => $ip,
		) );

		$this->assertSame( $ip, $wpdb->get_var( $wpdb->prepare( "SELECT ip_address FROM $table WHERE id = %d", $wpdb->insert_id ) ) );
	}

	public function test_on_delete_blog() {
		$tables = array(
			'some-table-name',
		);

		$table_name = $this->table_manager->get_log_table_name();
		$expected = array_merge( $tables, array( $table_name ) );

		$actual = $this->table_manager->delete_table_from_deleted_blog( $tables );

		$this->assertEquals( $expected, $actual );
	}
}
