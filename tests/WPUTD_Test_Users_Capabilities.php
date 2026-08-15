<?php
/**
 * Demonstrates self::factory()->user, wp_set_current_user(), and
 * current_user_can() — the standard pattern for testing anything
 * permission-related (admin pages, REST endpoints, capability gates).
 */
class WPUTD_Test_Users_Capabilities extends WP_UnitTestCase {

	public function test_administrator_can_edit_posts() {
		$admin_id = self::factory()->user->create( array( 'role' => 'administrator' ) );

		wp_set_current_user( $admin_id );

		$this->assertTrue( current_user_can( 'edit_posts' ) );
		$this->assertTrue( current_user_can( 'publish_posts' ) );
	}

	public function test_subscriber_cannot_publish_posts() {
		$subscriber_id = self::factory()->user->create( array( 'role' => 'subscriber' ) );

		wp_set_current_user( $subscriber_id );

		$this->assertFalse( current_user_can( 'publish_posts' ) );
		$this->assertFalse( current_user_can( 'edit_others_posts' ) );
	}

	public function test_editor_can_edit_but_not_manage_options() {
		$editor_id = self::factory()->user->create( array( 'role' => 'editor' ) );

		wp_set_current_user( $editor_id );

		$this->assertTrue( current_user_can( 'edit_others_posts' ) );
		$this->assertFalse( current_user_can( 'manage_options' ) );
	}

	public function test_create_many_users_at_once() {
		// create_many() is handy when you just need N users to exist,
		// e.g. to test an author list or "users with role X" query.
		$user_ids = self::factory()->user->create_many( 5, array( 'role' => 'subscriber' ) );

		$this->assertCount( 5, $user_ids );

		foreach ( $user_ids as $user_id ) {
			$user = get_user_by( 'id', $user_id );
			$this->assertInstanceOf( 'WP_User', $user );
			$this->assertContains( 'subscriber', $user->roles );
		}
	}

	public function test_book_author_is_set_correctly_via_factory() {
		$author_id = self::factory()->user->create( array( 'role' => 'author' ) );

		$post_id = self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_author' => $author_id,
			)
		);

		$post = get_post( $post_id );

		$this->assertEquals( $author_id, $post->post_author );
	}
}
