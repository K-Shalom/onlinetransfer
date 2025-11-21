import React, { useState, useEffect } from 'react';
import { 
  Box, 
  Typography, 
  Avatar, 
  Paper, 
  Grid, 
  Card, 
  CardContent, 
  CardHeader,
  IconButton,
  Badge
} from '@mui/material';
import { Notifications as NotificationsIcon } from '@mui/icons-material';
import { getPlayers } from '../services/api';
import NotificationBell from '../components/NotificationBell';

export default function DashboardPage() {
  const [user, setUser] = useState({
    name: 'Loading...',
    email: 'Loading...',
    role: 'club',
    avatar: '',
  });
  const [playerCount, setPlayerCount] = useState(0);
  const [notifications, setNotifications] = useState(0);

  useEffect(() => {
    // Fetch user data from session/local storage
    const userData = JSON.parse(localStorage.getItem('user') || '{}');
    if (userData) {
      setUser({
        name: userData.name || 'Club Representative',
        email: userData.email || 'user@club.com',
        role: userData.role || 'club',
        avatar: userData.avatar || '',
      });
    }

    // Fetch player count for this club
    const fetchPlayerCount = async () => {
      try {
        const response = await getPlayers({ club_id: userData.club_id });
        setPlayerCount(response.data?.length || 0);
      } catch (error) {
        console.error('Error fetching player count:', error);
      }
    };

    fetchPlayerCount();
  }, []);

  return (
    <Box p={3}>
      <Box display="flex" justifyContent="space-between" alignItems="center" mb={3}>
        <Typography variant="h4">Club Dashboard</Typography>
        <Box display="flex" alignItems="center">
          <NotificationBell />
        </Box>
      </Box>

      <Grid container spacing={3} mb={4}>
        <Grid item xs={12} md={4}>
          <Card>
            <CardContent>
              <Typography color="textSecondary" gutterBottom>
                Club Information
              </Typography>
              <Box display="flex" alignItems="center" mt={2} mb={2}>
                <Avatar 
                  sx={{ 
                    bgcolor: 'primary.main', 
                    width: 64, 
                    height: 64, 
                    mr: 2 
                  }} 
                  src={user.avatar}
                >
                  {user.name[0]}
                </Avatar>
                <Box>
                  <Typography variant="h6">{user.name}</Typography>
                  <Typography color="textSecondary">{user.email}</Typography>
                  <Typography color="textSecondary" variant="body2">
                    Club Representative
                  </Typography>
                </Box>
              </Box>
            </CardContent>
          </Card>
        </Grid>

        <Grid item xs={12} md={4}>
          <Card>
            <CardContent>
              <Typography color="textSecondary" gutterBottom>
                Players
              </Typography>
              <Typography variant="h4">{playerCount}</Typography>
              <Typography color="textSecondary" variant="body2">
                Total players in your club
              </Typography>
            </CardContent>
          </Card>
        </Grid>

        <Grid item xs={12} md={4}>
          <Card>
            <CardContent>
              <Typography color="textSecondary" gutterBottom>
                Quick Actions
              </Typography>
              <Typography variant="body2" color="primary" sx={{ cursor: 'pointer', '&:hover': { textDecoration: 'underline' } }}>
                • Add New Player
              </Typography>
              <Typography variant="body2" color="primary" sx={{ cursor: 'pointer', '&:hover': { textDecoration: 'underline' } }}>
                • View All Players
              </Typography>
              <Typography variant="body2" color="primary" sx={{ cursor: 'pointer', '&:hover': { textDecoration: 'underline' } }}>
                • View Transfer Requests
              </Typography>
            </CardContent>
          </Card>
        </Grid>
      </Grid>

      <Paper sx={{ p: 3, mb: 3 }}>
        <Typography variant="h6" gutterBottom>
          Recent Activity
        </Typography>
        <Typography color="textSecondary">
          Your recent activities and updates will appear here.
        </Typography>
      </Paper>
    </Box>
  );
}
