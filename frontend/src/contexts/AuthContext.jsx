// src/contexts/AuthContext.jsx
import { createContext, useContext, useState, useEffect } from 'react';
import { loginUser, registerUser, logoutUser, getMe, getStoredUser } from '../api/auth';

const AuthContext = createContext(null);

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(getStoredUser());
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    

    // Vérifier le token au chargement
    useEffect(() => {
        const checkAuth = async () => {
            const token = localStorage.getItem('token');
            if (token) {
                try {
                    const userData = await getMe();
                    setUser(userData);
                    localStorage.setItem('user', JSON.stringify(userData));
                } catch (err) {
                    console.error('Token invalide:', err);
                    localStorage.removeItem('token');
                    localStorage.removeItem('user');
                    setUser(null);
                }
            }
            setLoading(false);
        };
        checkAuth();
    }, []);

    // Login
    const login = async (email, mot_de_passe) => {
        setError(null);
        try {
            const data = await loginUser(email, mot_de_passe);
            setUser(data.user);
            return data;
        } catch (err) {
            const message = err.response?.data?.message || 'Erreur de connexion';
            setError(message);
            throw err;
        }
    };

    // Register
    const register = async (formData) => {
        setError(null);
        try {
            const data = await registerUser(formData);
            setUser(data.user);
            return data;
        } catch (err) {
            const message = err.response?.data?.message || "Erreur d'inscription";
            setError(message);
            throw err;
        }
    };

    // Logout
    const logout = async () => {
        await logoutUser();
        setUser(null);
    };

    // Vérifier le rôle
    const hasRole = (roles) => {
        if (!user) return false;
        if (typeof roles === 'string') return user.role === roles;
        return roles.includes(user.role);
    };

    const value = {
        user,
        loading,
        error,
        login,
        register,
        logout,
        hasRole,
        isAuthenticated: !!user,
    };

    return (
        <AuthContext.Provider value={value}>
            {children}
        </AuthContext.Provider>
    );
};

// Hook personnalisé
export const useAuth = () => {
    const context = useContext(AuthContext);
    if (!context) {
        throw new Error('useAuth doit être utilisé dans un AuthProvider');
    }
    return context;
};

export default AuthContext;