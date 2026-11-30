<?php
defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

$linkUrl    = htmlspecialchars($params->get('link_url', 'https://chaoticfishdesign.com'), ENT_QUOTES, 'UTF-8');
$linkTarget = $params->get('link_target', '_blank') === '_self' ? '_self' : '_blank';
$badgeWidth = (int) $params->get('badge_width', 200);
$altText    = htmlspecialchars($params->get('alt_text', 'Chaotic Fish Design Studio'), ENT_QUOTES, 'UTF-8');
$customCss  = (string) $params->get('custom_css', '');

require ModuleHelper::getLayoutPath('mod_cfdbadge', $params->get('layout', 'default'));
