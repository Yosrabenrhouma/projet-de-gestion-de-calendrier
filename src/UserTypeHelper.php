<?php

/**
 * Helper class to display user type indicators (Human vs AI)
 */
class UserTypeHelper
{
    /**
     * Get user badge HTML for human/AI distinction
     * @param string $username Username to display
     * @param bool $isAI Whether the user is an AI (default: false for human)
     * @return string HTML badge
     */
    public static function getUserBadge($username, $isAI = false)
    {
        if ($isAI) {
            return sprintf(
                '<span class="user-badge-ai"><i class="fas fa-robot"></i>%s</span>',
                htmlspecialchars($username)
            );
        } else {
            return sprintf(
                '<span class="user-badge-human"><i class="fas fa-heart"></i>%s</span>',
                htmlspecialchars($username)
            );
        }
    }

    /**
     * Get user type indicator (small badge)
     * @param bool $isAI Whether the user is an AI
     * @return string HTML indicator
     */
    public static function getUserTypeIndicator($isAI = false)
    {
        if ($isAI) {
            return '<span class="user-type-indicator ai"><i class="fas fa-robot"></i>IA</span>';
        } else {
            return '<span class="user-type-indicator human"><i class="fas fa-heart"></i>Humain</span>';
        }
    }

    /**
     * Get timeline marker for activities
     * @param bool $isAI Whether the user is an AI
     * @param string $icon Icon to display (default: auto)
     * @return string HTML marker
     */
    public static function getTimelineMarker($isAI = false, $icon = 'auto')
    {
        if ($icon === 'auto') {
            $icon = $isAI ? 'fa-robot' : 'fa-user';
        }
        
        $class = $isAI ? 'ai' : 'human';
        
        return sprintf(
            '<div class="timeline-marker %s"><i class="fas %s"></i></div>',
            $class,
            $icon
        );
    }

    /**
     * Get avatar with type indicator
     * @param string $username Username for initials
     * @param bool $isAI Whether the user is an AI
     * @return string HTML avatar
     */
    public static function getAvatarWithIndicator($username, $isAI = false)
    {
        $initials = implode('', array_map(fn($word) => strtoupper($word[0]), explode(' ', $username)));
        $initials = substr($initials, 0, 2);
        $typeClass = $isAI ? 'ai' : 'human';
        $typeIcon = $isAI ? 'fa-robot' : 'fa-heart';

        return sprintf(
            '<div class="avatar-with-indicator">
                <div class="avatar">%s</div>
                <div class="type-badge %s"><i class="fas %s"></i></div>
            </div>',
            htmlspecialchars($initials),
            $typeClass,
            $typeIcon
        );
    }

    /**
     * Get activity item HTML
     * @param string $username Username
     * @param string $content Activity content/message
     * @param bool $isAI Whether the user is an AI
     * @param string $timestamp Optional timestamp
     * @return string HTML activity item
     */
    public static function getActivityItem($username, $content, $isAI = false, $timestamp = '')
    {
        $typeClass = $isAI ? 'ai' : 'human';
        $typeIcon = $isAI ? 'fa-robot' : 'fa-user-circle';
        $typeLabel = $isAI ? 'IA' : 'Humain';
        
        $timestampHtml = $timestamp ? sprintf('<small style="color: #a0aec0;">%s</small>', htmlspecialchars($timestamp)) : '';

        return sprintf(
            '<div class="activity-item %s">
                <div class="activity-content">
                    <div class="activity-author">
                        <i class="fas %s"></i>
                        <strong>%s</strong>
                        <span class="user-type-indicator %s" style="margin-left: 0.5rem;">
                            <i class="fas %s"></i>%s
                        </span>
                        %s
                    </div>
                    <div class="activity-text">%s</div>
                </div>
            </div>',
            $typeClass,
            $typeIcon,
            htmlspecialchars($username),
            $typeClass,
            $isAI ? 'fa-robot' : 'fa-heart',
            $typeLabel,
            $timestampHtml,
            htmlspecialchars($content)
        );
    }

    /**
     * Get user card HTML
     * @param string $username Username
     * @param string $email Email address
     * @param string $role User role (admin/user)
     * @param bool $isAI Whether the user is an AI
     * @return string HTML user card
     */
    public static function getUserCard($username, $email, $role = 'user', $isAI = false)
    {
        $typeClass = $isAI ? 'ai' : 'human';
        $roleClass = $role === 'admin' ? 'admin' : 'user';
        $roleLabel = $role === 'admin' ? 'Administrateur' : 'Utilisateur';
        $typeLabel = $isAI ? 'IA' : 'Humain';
        $typeIcon = $isAI ? 'fa-robot' : 'fa-heart';

        return sprintf(
            '<div class="user-card">
                <div class="user-name">
                    <i class="fas %s"></i>
                    %s
                    <span class="user-type-indicator %s" style="margin-left: auto;">
                        <i class="fas %s"></i>%s
                    </span>
                </div>
                <div class="user-email">%s</div>
                <span class="user-role %s">%s</span>
            </div>',
            $typeIcon,
            htmlspecialchars($username),
            $typeClass,
            $isAI ? 'fa-robot' : 'fa-heart',
            $typeLabel,
            htmlspecialchars($email),
            $roleClass,
            $roleLabel
        );
    }
}
?>
