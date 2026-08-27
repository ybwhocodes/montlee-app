import type { Batch } from '@/Modules/Batch/types/batch';
import type { Pond } from '@/Modules/Pond/types/pond';
import type { User } from '@/Modules/User/types/user';

export type Harvest = {
    id: number;
    code: string;
    batch_id: number;
    pond_id: number;
    user_id: number;
    harvest_date: string;
    harvest_qty_kg: string | number;
    price_per_kg: string | number;
    total_sales: string | number;
    photo_url: string | null; // legacy single photo
    photos: string[] | null; // multi-photo array
    notes: string | null;
    batch: Batch;
    pond: Pond;
    user: User;
};

export type HarvestAssignment = {
    id: number;
    batch_id: number;
    pond_id: number;
    seed_qty: number;
    status: string;
    batch: Batch;
    pond: Pond;
};
