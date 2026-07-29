export interface User {
  id: number;
  name: string;
  email: string;
  role?: string;
  roles?: Role[];
  avatar?: string;
  status: 'active' | 'inactive';
  created_at: string;
}

export interface Role {
  id: number;
  name: string;
  guard_name: string;
  permissions_count?: number;
  permissions?: Permission[];
}

export interface Permission {
  id: number;
  name: string;
  guard_name: string;
  category?: string;
}

export interface Lead {
  id: number;
  name: string;
  email: string;
  phone: string;
  status: 'NOVO' | 'EM_ATENDIMENTO' | 'CONVERTIDO' | 'PERDIDO';
  source: string;
  notes?: string;
  created_at: string;
}

export interface MenuItem {
  id: number;
  title: string;
  route?: string;
  icon?: string;
  order: number;
  is_active: boolean;
  category_id?: number;
  children?: MenuItem[];
}

export interface MenuCategory {
  id: number;
  name: string;
  order: number;
  items: MenuItem[];
}

export interface DashboardStats {
  totalLeads: number;
  newLeadsToday: number;
  inProgressLeads: number;
  convertedLeads: number;
  conversionRate: number;
  monthlyTrends: { month: string; leads: number; converted: number }[];
  leadsBySource: { source: string; count: number }[];
}

export interface AuditLog {
  id: number;
  user_name: string;
  event: string;
  auditable_type: string;
  ip_address: string;
  created_at: string;
  old_values?: Record<string, any>;
  new_values?: Record<string, any>;
}

export interface SystemSetting {
  key: string;
  value: string;
  group: string;
  description?: string;
}
