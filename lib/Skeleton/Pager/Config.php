<?php
/**
 * Config class
 * Configuration for Skeleton\File\Picture
 *
 * @author Christophe Gosiau <christophe@tigron.be>
 * @author Gerry Demaret <gerry@tigron.be>
 */

namespace Skeleton\Pager;

class Config {

	/**
	 * Items per page
	 *
	 * @access public
	 * @var int $items_per_page
	 */
	public static $items_per_page = 20;

	/**
	 * Per page list
	 *
	 * @access public
	 * @var array $per_page_list
	 */
	public static $per_page_list = [20, 50, 100];

	/**
	 * Sticky pager
	 *
	 * Remember pager when navigating away and back to the module
	 *
	 * @access public
	 * @var bool $sticky_pager
	 */
	public static $sticky_pager = false;

	/**
	 * Jump to
	 *
	 * Enables jump_to input field
	 *
	 * @access public
	 * @var bool $jump_to
	 */
	public static $jump_to = true;

	/**
	 * Hash encryption key
	 *
	 * Set to null to disable encryption. Note that changing the key will
	 * invalidate all previous links.
	 *
	 * @access public
	 * @var string $hash_key
	 */
	public static $hash_key = null;

	/**
	 * Legacy hash fallback
	 *
	 * Allow fallback to unencrypted hash decoding. Note that this would still
	 * allow manipulated hashes to be submitted.
	 *
	 * @access public
	 * @var bool $hash_legacy_fallback
	 */
	public static $hash_legacy_fallback = false;

	/**
	 * Hash time to live
	 *
	 * Make hashes expire after a given amount of seconds. This requires the
	 * encryption to be enabled. Set to null or 0 to disable.
	 *
	 * @access public
	 * @var int $hash_ttl
	 */
	public static $hash_ttl = null;

	/**
	 * Links template
	 *
	 * Set the template to render the page links
	 *
	 * @access public
	 * @var string $links_template
	 */
	public static $links_template = '@skeleton-pager\bootstrap3\links.twig';

	/**
	 * Per page switch template
	 *
	 * Set the template to render the per page switch
	 *
	 * @access public
	 * @var string $per_page_template
	 */
	public static $per_page_template = '@skeleton-pager\bootstrap3\per_page.twig';

	/**
	 * header template
	 *
	 * Set the template to render the page header
	 *
	 * @access public
	 * @var string $header_template
	 */
	public static $header_template = '@skeleton-pager\bootstrap3\header.twig';

}
