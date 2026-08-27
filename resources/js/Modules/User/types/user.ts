import type { Role } from '@/types/auth';

export type User = {
    id: number;
    name: string;
    email: string;
    phone?: string | null;
    status: boolean;
    role_id: number;
    role?: Role | null;
    email_verified_at: string | null;
    last_login_at: string | null;
    created_at: string;
    updated_at: string;
};
