import type { Batch } from '@/Modules/Batch/types/batch';

export type NotificationType = 'FEEDING' | 'BATCH' | 'HARVEST' | 'SYSTEM' | 'ALERT';

export type Notification = {
    id: number;
    user_id: number | null;
    batch_id: number | null;
    title: string;
    description: string;
    type: NotificationType;
    is_read: boolean;
    read_at: string | null;
    created_at: string;
    updated_at: string;
    batch?: Batch | null;
};

export type NotificationStats = {
    total: number;
    unread: number;
    today: number;
    this_week: number;
};

export type NotificationFilter = {
    type?: NotificationType | null;
    unread_only?: boolean;
};

export type NotificationTypeOption = {
    value: NotificationType;
    label: string;
};
