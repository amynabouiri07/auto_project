// src/App.jsx
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider } from './contexts/AuthContext';

// Layout
import Layout from './components/layout/Layout';

// Routes protégées
import ProtectedRoute from './routes/ProtectedRoute';
import RoleRoute from './routes/RoleRoute';

// Pages Auth
import Login from './pages/auth/Login';
import Register from './pages/auth/Register';
import Unauthorized from './pages/Unauthorized';

// Dashboards
import AdminDashboard from './pages/admin/Dashboard';
import ManagerDashboard from './pages/manager/Dashboard';
import FormateurDashboard from './pages/formateur/Dashboard';
import UserDashboard from './pages/user/Dashboard';

function App() {
    return (
        <BrowserRouter>
            <AuthProvider>
                <Routes>
                    {/* Routes publiques */}
                    <Route path="/login" element={<Login />} />
                    <Route path="/register" element={<Register />} />
                    <Route path="/unauthorized" element={<Unauthorized />} />

                    {/* Routes protégées avec Layout */}
                    <Route
                        element={
                            <ProtectedRoute>
                                <Layout />
                            </ProtectedRoute>
                        }
                    >
                        {/* Admin */}
                        <Route
                            path="/admin"
                            element={
                                <RoleRoute roles={['ADMIN']}>
                                    <AdminDashboard />
                                </RoleRoute>
                            }
                        />

                        {/* Manager */}
                        <Route
                            path="/manager"
                            element={
                                <RoleRoute roles={['MANAGER']}>
                                    <ManagerDashboard />
                                </RoleRoute>
                            }
                        />

                        {/* Formateur */}
                        <Route
                            path="/formateur"
                            element={
                                <RoleRoute roles={['FORMATEUR']}>
                                    <FormateurDashboard />
                                </RoleRoute>
                            }
                        />

                        {/* User */}
                        <Route
                            path="/dashboard"
                            element={
                                <RoleRoute roles={['USER']}>
                                    <UserDashboard />
                                </RoleRoute>
                            }
                        />
                    </Route>

                    {/* Redirection par défaut */}
                    <Route path="/" element={<Navigate to="/login" replace />} />
                    <Route path="*" element={<Navigate to="/login" replace />} />
                </Routes>
            </AuthProvider>
        </BrowserRouter>
    );
}

export default App;