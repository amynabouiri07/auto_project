// src/pages/auth/Login.jsx
import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../../contexts/AuthContext';

const Login = () => {
    const [email, setEmail] = useState('');
    const [motDePasse, setMotDePasse] = useState('');
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const { login } = useAuth();
    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError('');

        try {
            const data = await login(email, motDePasse);
            const role = data.user.role;

            // Rediriger selon le rôle
            switch (role) {
                case 'ADMIN':
                    navigate('/admin');
                    break;
                case 'MANAGER':
                    navigate('/manager');
                    break;
                case 'FORMATEUR':
                    navigate('/formateur');
                    break;
                default:
                    navigate('/dashboard');
            }
        } catch (err) {
            if (err.response?.status === 422) {
                setError('Email ou mot de passe incorrect.');
            } else if (err.response?.status === 403) {
                setError('Votre compte est bloqué ou supprimé.');
            } else {
                setError('Erreur de connexion. Vérifiez le serveur.');
            }
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 px-4">
            <div className="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
                {/* Header */}
                <div className="text-center mb-8">
                    <h1 className="text-3xl font-bold text-gray-800">🎓 Quiz Platform</h1>
                    <p className="text-gray-500 mt-2">Connectez-vous à votre compte</p>
                </div>

                {/* Erreur */}
                {error && (
                    <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                        ⚠️ {error}
                    </div>
                )}

                {/* Formulaire */}
                <form onSubmit={handleSubmit} className="space-y-5">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">
                            Adresse email
                        </label>
                        <input
                            type="email"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            placeholder="exemple@email.com"
                            required
                            className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">
                            Mot de passe
                        </label>
                        <input
                            type="password"
                            value={motDePasse}
                            onChange={(e) => setMotDePasse(e.target.value)}
                            placeholder="••••••••"
                            required
                            className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {loading ? (
                            <span className="flex items-center justify-center gap-2">
                                <span className="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                Connexion...
                            </span>
                        ) : (
                            'Se connecter'
                        )}
                    </button>
                </form>

                {/* Lien inscription */}
                <p className="text-center text-gray-500 text-sm mt-6">
                    Pas encore de compte ?{' '}
                    <Link to="/register" className="text-blue-600 hover:underline font-medium">
                        S'inscrire
                    </Link>
                </p>

                {/* Comptes de test */}
                <div className="mt-8 pt-6 border-t border-gray-100">
                    <p className="text-xs text-gray-400 text-center mb-3">Comptes de test :</p>
                    <div className="grid grid-cols-2 gap-2 text-xs">
                        <button
                            type="button"
                            onClick={() => { setEmail('admin@example.com'); setMotDePasse('password'); }}
                            className="bg-purple-50 text-purple-700 px-3 py-2 rounded-lg hover:bg-purple-100 transition"
                        >
                            👑 Admin
                        </button>
                        <button
                            type="button"
                            onClick={() => { setEmail('manager@example.com'); setMotDePasse('password'); }}
                            className="bg-green-50 text-green-700 px-3 py-2 rounded-lg hover:bg-green-100 transition"
                        >
                            👔 Manager
                        </button>
                        <button
                            type="button"
                            onClick={() => { setEmail('formateur@example.com'); setMotDePasse('password'); }}
                            className="bg-orange-50 text-orange-700 px-3 py-2 rounded-lg hover:bg-orange-100 transition"
                        >
                            🎓 Formateur
                        </button>
                        <button
                            type="button"
                            onClick={() => { setEmail('user1@example.com'); setMotDePasse('password'); }}
                            className="bg-blue-50 text-blue-700 px-3 py-2 rounded-lg hover:bg-blue-100 transition"
                        >
                            👤 User
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Login;