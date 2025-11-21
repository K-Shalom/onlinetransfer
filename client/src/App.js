import React from 'react';
import { Box } from '@mui/material';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider, useAuth } from './context/AuthContext';
import { ThemeContextProvider, useThemeContext } from './context/ThemeContext';
import RegisterForm from './components/RegisterForm';
import LoginForm from './components/LoginForm';
import PlayerListPage from './pages/PlayerListPage';
import DashboardPage from './pages/DashboardPage';
import Toast from './components/Toast';
import ClubListPage from './pages/ClubListPage';
import TransferListPage from './pages/TransferListPage';
import NotificationBell from './components/NotificationBell';

const AppContent = () => {
  const { theme } = useThemeContext();
  const { isAuthenticated } = useAuth();

  return (
    <div
      style={{
        minHeight: '100vh',
        backgroundColor: theme.palette.background.default,
        color: theme.palette.text.primary,
      }}
    >
      <Toast />
      {isAuthenticated() && (
        <Box
          display="flex"
          justifyContent="flex-end"
          alignItems="center"
          p={2}
          sx={{
            backgroundColor: theme.palette.background.paper,
            borderBottom: `1px solid ${theme.palette.divider}`,
          }}
        >
          <NotificationBell />
        </Box>
      )}
      <Routes>
        <Route path="/register" element={<RegisterForm />} />
        <Route path="/login" element={<LoginForm />} />
        <Route
          path="/players"
          element={isAuthenticated() ? <PlayerListPage /> : <Navigate to="/login" state={{ from: '/players' }} replace />}
        />
        <Route
          path="/dashboard"
          element={isAuthenticated() ? <DashboardPage /> : <Navigate to="/login" state={{ from: '/dashboard' }} replace />}
        />
        <Route
          path="/clubs"
          element={isAuthenticated() ? <ClubListPage /> : <Navigate to="/login" state={{ from: '/clubs' }} replace />}
        />
        <Route
          path="/transfers"
          element={isAuthenticated() ? <TransferListPage /> : <Navigate to="/login" state={{ from: '/transfers' }} replace />}
        />
        <Route
          path="/"
          element={isAuthenticated() ? <Navigate to="/dashboard" /> : <Navigate to="/login" />}
        />
      </Routes>
    </div>
  );
};

function App() {
  return (
    <Router>
      <ThemeContextProvider>
        <AuthProvider>
          <AppContent />
        </AuthProvider>
      </ThemeContextProvider>
    </Router>
  );
}

export default App;
