// src/pages/Unauthorized.jsx
import { Link } from 'react-router-dom';

const Unauthorized = () => {
    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-50">
            <div className="text-center">
                <div className="text-6xl mb-4">🚫</div>
                <h1 className="text-3xl font-bold text-gray-800 mb-2">Accès refusé</h1>
                <p className="text-gray-500 mb-6">Vous n'avez pas les permissions pour accéder à cette page.</p>
                <Link
                    to="/login"
                    className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition"
                >
                    Retour à la connexion
                </Link>
            </div>
        </div>
    );
};

export default Unauthorized;