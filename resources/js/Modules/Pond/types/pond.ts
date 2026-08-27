export type Pond = {
    id: number;
    code: string;
    name: string;
    location: string | null;
    latitude: string | number | null;
    longitude: string | number | null;
    size: string | null;
    capacity: number;
    pond_type: string | null;
    status: string;
    notes: string | null;
    created_at: string;
    updated_at: string;
};

export type PondForm = {
    code: string;
    name: string;
    location: string;
    latitude: string;
    longitude: string;
    size: string;
    capacity: number;
    pond_type: string;
    status: string;
    notes: string;
};

export const POND_STATUS_OPTIONS = [
    { value: 'EMPTY', label: 'Kosong', color: 'default' },
    { value: 'ACTIVE', label: 'Aktif', color: 'success' },
    { value: 'MAINTENANCE', label: 'Maintenance', color: 'warning' },
    { value: 'BROKEN', label: 'Rusak', color: 'destructive' },
] as const;
