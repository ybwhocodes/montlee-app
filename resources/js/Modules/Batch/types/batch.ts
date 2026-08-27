import type { Pond } from '@/Modules/Pond/types/pond';

export type BatchPond = {
    id: number;
    batch_id: number;
    pond_id: number;
    seed_qty: number;
    status: string;
    pond: Pond;
};

export type Batch = {
    id: number;
    code: string;
    name: string;
    seed_date: string;
    total_seed: number;
    fish_type: string | null;
    seed_size: string | null;
    supplier: string | null;
    seed_price: string | number | null;
    status: string;
    notes: string | null;
    batch_ponds: BatchPond[];
    created_at: string;
    updated_at: string;
};

export const BATCH_STATUS_OPTIONS = [
    { value: 'PREPARATION', label: 'Preparation' },
    { value: 'ACTIVE', label: 'Aktif' },
    { value: 'HARVEST_PARTIAL', label: 'Panen Parsial' },
    { value: 'HARVEST_COMPLETED', label: 'Panen Selesai' },
    { value: 'CANCELLED', label: 'Dibatalkan' },
] as const;
