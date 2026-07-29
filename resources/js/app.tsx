import React, { Suspense, lazy } from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { Toaster } from 'react-hot-toast';
import { AdminLayout } from './components/layouts/AdminLayout';
import '../css/app.css';

// Lazy loading das páginas para máxima otimização
const DashboardPage = lazy(() => import('./pages/dashboard/DashboardPage').then(m => ({ default: m.DashboardPage })));
const LeadsListPage = lazy(() => import('./pages/leads/LeadsListPage').then(m => ({ default: m.LeadsListPage })));
const UsersListPage = lazy(() => import('./pages/users/UsersListPage').then(m => ({ default: m.UsersListPage })));
const RolesListPage = lazy(() => import('./pages/roles/RolesListPage').then(m => ({ default: m.RolesListPage })));
const PermissionsListPage = lazy(() => import('./pages/permissions/PermissionsListPage').then(m => ({ default: m.PermissionsListPage })));
const MenusListPage = lazy(() => import('./pages/menus/MenusListPage').then(m => ({ default: m.MenusListPage })));
const SystemSettingsPage = lazy(() => import('./pages/settings/SystemSettingsPage').then(m => ({ default: m.SystemSettingsPage })));
const PortalSettingsPage = lazy(() => import('./pages/portal/PortalSettingsPage').then(m => ({ default: m.PortalSettingsPage })));
const LandingPage = lazy(() => import('./pages/portal/LandingPage').then(m => ({ default: m.LandingPage })));
const ProfileEditPage = lazy(() => import('./pages/profile/ProfileEditPage').then(m => ({ default: m.ProfileEditPage })));
const AuditLogsPage = lazy(() => import('./pages/audits/AuditLogsPage').then(m => ({ default: m.AuditLogsPage })));
const LoginPage = lazy(() => import('./pages/auth/LoginPage').then(m => ({ default: m.LoginPage })));

const LoadingSpinner = () => (
  <div className="flex items-center justify-center min-h-[400px]">
    <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-accent"></div>
  </div>
);

export function App() {
  return (
    <BrowserRouter>
      <Toaster position="top-right" toastOptions={{ duration: 4000 }} />
      <Suspense fallback={<LoadingSpinner />}>
        <Routes>
          {/* Landing Page Pública em React */}
          <Route path="/" element={<LandingPage />} />
          <Route path="/login" element={<LoginPage />} />

          {/* Rotas Protegidas do Admin */}
          <Route path="/admin" element={<AdminLayout />}>
            <Route index element={<Navigate to="/admin/dashboard" replace />} />
            <Route path="dashboard" element={<DashboardPage />} />
            <Route path="profile" element={<ProfileEditPage />} />
            <Route path="leads" element={<LeadsListPage />} />
            <Route path="users" element={<UsersListPage />} />
            <Route path="roles" element={<RolesListPage />} />
            <Route path="permissions" element={<PermissionsListPage />} />
            <Route path="menus" element={<MenusListPage />} />
            <Route path="portal/settings" element={<PortalSettingsPage />} />
            <Route path="portal/sections" element={<PortalSettingsPage />} />
            <Route path="settings" element={<SystemSettingsPage />} />
            <Route path="logs" element={<AuditLogsPage />} />
          </Route>

          {/* Redirecionamento Padrão */}
          <Route path="*" element={<Navigate to="/admin/dashboard" replace />} />
        </Routes>
      </Suspense>
    </BrowserRouter>
  );
}

const rootElement = document.getElementById('root');
if (rootElement) {
  ReactDOM.createRoot(rootElement).render(
    <React.StrictMode>
      <App />
    </React.StrictMode>
  );
}
