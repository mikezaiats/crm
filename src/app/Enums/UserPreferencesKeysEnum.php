<?php

namespace App\Enums;

enum UserPreferencesKeysEnum: string
{
    case LANGUAGE = 'global.language';
    case TWO_FACTOR_ENABLED = 'global.two_factor.enabled';
    case TWO_FACTOR_CHANNELS = 'global.two_factor.channels';
    case NOTIFICATION_SUBSCRIPTIONS = 'global.notification_subscriptions';
    case SALES = 'global.sales';
    case DISPLAY_ACCOUNT_MANAGER_WIDGET = 'display_account_manager_widget';
    case RECEIVE_TEAM_NOTIFICATIONS = 'receive_team_notifications';
    case THEME = 'global.theme';
}
