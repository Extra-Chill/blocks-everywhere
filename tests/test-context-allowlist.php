<?php

use Automattic\Blocks_Everywhere\Engine;
use PHPUnit\Framework\TestCase;
use function Automattic\Blocks_Everywhere\Contexts\bbpress_context;
use function Automattic\Blocks_Everywhere\Contexts\buddypress_context;
use function Automattic\Blocks_Everywhere\Contexts\comments_context;

class Context_Allowlist_Test extends TestCase {
	private $engine;
	private $content = '<!-- wp:quote --><blockquote><!-- wp:paragraph {"className":"kept"} --><p>safe</p><!-- /wp:paragraph --><!-- wp:rss /--><!-- wp:paragraph --><p>last</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->';

	protected function setUp(): void {
		$GLOBALS['__wp_filters'] = [];
		$GLOBALS['__wp_current_filter'] = [];
		$GLOBALS['__rendered_blocks'] = [];
		$GLOBALS['allowedtags'] = [];
		$this->engine = new Engine();
		add_filter( 'blocks_everywhere_allowed_blocks', function ( $allowed, $type ) {
			// No active editor: the hook must still supply its actual context type.
			return in_array( $type, [ 'bbpress', 'buddypress', 'comments' ], true )
				? [ 'core/quote', 'core/paragraph' ] : [];
		}, 10, 2 );
		foreach ( [ 'bbpress', 'buddypress', 'comments' ] as $type ) {
			add_filter( 'blocks_everywhere_' . $type, function () { return true; } );
		}
		bbpress_context( $this->engine );
		buddypress_context( $this->engine );
		comments_context( $this->engine );
		$GLOBALS['wp_embed'] = new class {
			public function autoembed( $content ) { return $content; }
		};
	}

	public function testSaveFiltersWithoutEditor() {
		foreach ( [ 'bbp_new_topic_pre_content', 'bbp_edit_topic_pre_content', 'bbp_new_reply_pre_content', 'bbp_edit_reply_pre_content', 'bbp_new_forum_pre_content', 'bbp_edit_forum_pre_content', 'pre_comment_content' ] as $hook ) {
			$saved = wp_unslash( apply_filters( $hook, wp_slash( $this->content ) ) );
			$this->assertStringNotContainsString( 'wp:rss', $saved, $hook );
			$this->assertStringContainsString( '"className":"kept"', $saved );
			$blocks = parse_blocks( $saved );
			$this->assertCount( 2, $blocks[0]['innerBlocks'] );
			$this->assertSame( $saved, serialize_blocks( $blocks ) );
		}
		$this->assertStringNotContainsString( 'wp:rss', apply_filters( 'bp_activity_content_before_save', $this->content ) );
		$this->assertSame( 'core', $this->engine->get_editor_type() );
	}

	public function testRenderFiltersExistingStoredContent() {
		foreach ( [ 'bbp_get_forum_content', 'bbp_get_topic_content', 'bbp_get_reply_content', 'bp_get_activity_content_body', 'comment_text' ] as $hook ) {
			$this->assertSame( '<blockquote><p>safe</p><p>last</p></blockquote>', apply_filters( $hook, $this->content ), $hook );
		}
		$this->assertNotContains( 'core/rss', $GLOBALS['__rendered_blocks'] );
		$this->assertContains( 'core/paragraph', $GLOBALS['__rendered_blocks'] );
	}

	private function allow_blocks( array $blocks ) {
		add_filter( 'blocks_everywhere_allowed_blocks', function () use ( $blocks ) {
			return $blocks;
		} );
	}

	private function comment_kses_tags() {
		return apply_filters( 'wp_kses_allowed_html', [], 'pre_comment_content' );
	}

	public function testCommentKsesAllowsHeadingMarkup() {
		$this->allow_blocks( [ 'core/paragraph', 'core/heading' ] );
		$tags = $this->comment_kses_tags();

		$this->assertArrayHasKey( 'h2', $tags );
		$this->assertArrayHasKey( 'class', $tags['h2'] );
	}

	public function testCommentKsesOmitsHeadingMarkupWithoutItsBlock() {
		$this->allow_blocks( [ 'core/paragraph' ] );

		$this->assertArrayNotHasKey( 'h2', $this->comment_kses_tags() );
	}

	public function testCommentKsesAllowsTableMarkup() {
		$this->allow_blocks( [ 'core/paragraph', 'core/table' ] );
		$tags = $this->comment_kses_tags();

		$this->assertArrayHasKey( 'table', $tags );
		$this->assertArrayHasKey( 'colspan', $tags['td'] );
		$this->assertArrayHasKey( 'rowspan', $tags['td'] );
		$this->assertArrayHasKey( 'scope', $tags['th'] );
	}

	public function testCommentKsesAllowsMediaMarkup() {
		$this->allow_blocks( [ 'core/paragraph', 'core/video', 'core/audio' ] );
		$tags = $this->comment_kses_tags();

		$this->assertArrayHasKey( 'src', $tags['video'] );
		$this->assertArrayHasKey( 'controls', $tags['video'] );
		$this->assertArrayHasKey( 'src', $tags['source'] );
		$this->assertArrayHasKey( 'srclang', $tags['track'] );
	}

	public function testCommentKsesAllowsSearchMarkup() {
		$this->allow_blocks( [ 'core/paragraph', 'core/search' ] );
		$tags = $this->comment_kses_tags();

		$this->assertArrayHasKey( 'method', $tags['form'] );
		$this->assertArrayHasKey( 'placeholder', $tags['input'] );
		$this->assertArrayHasKey( 'type', $tags['button'] );
	}

	public function testCommentsContextOptsIntoBodyClasses() {
		// The comment form loads after <body>, so the scope classes must reach
		// the page through the editor settings (#comments dark mode).
		$this->assertTrue( comments_context( $this->engine )['body_classes'] );
	}

	public function testPlainContentIsUnchanged() {
		$plain = ' plain <b>HTML</b> and &lt;!-- wp:rss /--&gt;';
		$this->assertSame( $plain, $this->engine->remove_blocks( $plain ) );
	}

	public function testParserDelimitersDoNotDependOnHasBlocks() {
		$content = "<!--\twp:rss /-->";
		$this->assertFalse( has_blocks( $content ) );
		$this->assertSame( '', $this->engine->remove_blocks( $content ) );
	}

	public function testEmptyContentCheckNeverRendersDisallowedBlocks() {
		$this->assertSame( '', $this->engine->filter_context_content( 'bbpress', 'no_empty_block_content', '<!-- wp:rss /-->' ) );
		$this->assertNotContains( 'core/rss', $GLOBALS['__rendered_blocks'] );
	}

	public function testCommentKsesSeesCommentsContext() {
		add_filter(
			'blocks_everywhere_allowed_blocks',
			function ( $allowed, $type ) {
				return 'comments' === $type ? array_merge( $allowed, [ 'core/image' ] ) : $allowed;
			},
			20,
			2
		);

		$tags = apply_filters( 'wp_kses_allowed_html', [], 'pre_comment_content' );

		$this->assertArrayHasKey( 'img', $tags );
		$this->assertArrayHasKey( 'src', $tags['img'] );
	}
}
