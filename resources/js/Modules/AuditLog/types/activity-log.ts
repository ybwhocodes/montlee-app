import type { User } from '@/Modules/User/types/user';

export type ActivityModule = 'USER' | 'POND' | 'BATCH' | 'FEEDING' | 'MORTALITY' | 'POND_CONDITION' | 'HARVEST' | 'OPERATIONAL_COST' | 'NOTIFICATION' | 'AUTH' | 'REPORT';

export type ActivityAction = 'CREATE' | 'UPDATE' | 'DELETE' | 'APPROVE' | 'LOGIN' | 'LOGOUT' | 'EXPORT' | 'VIEW';

export type ActivityLog = {
    id: number;
    user_id: number | null;
    module: ActivityModule;
    action: ActivityAction;
    reference_id: number | null;
    payload: Record<string, unknown> | null;
    ip_address: string | null;
    user_agent: string | null;
    created_at: string;
    user?: User | null;
};

export type ActivityLogStats = {
    total: number;
    today: number;
    this_week: number;
    unique_users: number;
};

export type ActivityModuleOption = { value: ActivityModule; label: string };
export type ActivityActionOption = { value: ActivityAction; label: string };
