// src/routes/RoleRoute.jsx
import { Navigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import LoadingSpinner from '../components/common/LoadingSpinner';

const RoleRoute = ({ children, roles }) => {
    const { isAuthenticated, hasRole, loading } = useAuth();

    if (loading) {
        return <LoadingSpinner />;
    }

    if (!isAuthenticated) {
        return <Navigate to="/login" replace />;
    }

    if (!hasRole(roles)) {
        return <Navigate to="/unauthorized" replace />;
    }

    return children;
};

export default RoleRoute;