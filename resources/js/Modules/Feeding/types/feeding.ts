import type { Batch } from '@/Modules/Batch/types/batch';
import type { Pond } from '@/Modules/Pond/types/pond';
import type { User } from '@/Modules/User/types/user';

export type Feeding = {
    id: number;
    batch_id: number;
    pond_id: number;
    user_id: number;
    feeding_date: string;
    feeding_time: string;
    session: string;
    feed_qty_kg: string | number;
    photo_url: string | null;
    latitude: string | number | null;
    longitude: string | number | null;
    notes: string | null;
    batch: Batch;
    pond: Pond;
    user: User;
};

export type FeedingAssignment = {
    id: number;
    batch_id: number;
    pond_id: number;
    seed_qty: number;
    status: string;
    batch: Batch;
    pond: Pond;
};

export const FEEDING_SESSION_OPTIONS = [
    { value: 'MORNING', label: 'Pagi' },
    { value: 'AFTERNOON', label: 'Siang' },
    { value: 'EVENING', label: 'Sore' },
    { value: 'NIGHT', label: 'Malam' },
] as const;
