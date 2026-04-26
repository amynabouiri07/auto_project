// src/api/auth.js
import api from './axios';

// Connexion
export const loginUser = async (email, mot_de_passe) => {
    const response = await api.post('/login', { email, mot_de_passe });
    const { token, user } = response.data;
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));
    return response.data;
};

// Inscription
export const registerUser = async (data) => {
    const response = await api.post('/register', data);
    const { token, user } = response.data;
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));
    return response.data;
};

// Déconnexion
export const logoutUser = async () => {
    try {
        await api.post('/logout');
    } catch (error) {
        console.error('Erreur logout:', error);
    } finally {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
    }
};

// Récupérer le profil
export const getMe = async () => {
    const response = await api.get('/me');
    return response.data.user;
};

// Mettre à jour le profil
export const updateProfile = async (data) => {
    const response = await api.put('/profile', data);
    return response.data;
};

// Changer le mot de passe
export const changePassword = async (data) => {
    const response = await api.put('/change-password', data);
    return response.data;
};

// Vérifier si connecté
export const isAuthenticated = () => {
    return !!localStorage.getItem('token');
};

// Récupérer le user du localStorage
export const getStoredUser = () => {
    const user = localStorage.getItem('user');
    return user ? JSON.parse(user) : null;
};