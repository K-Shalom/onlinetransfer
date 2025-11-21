import React, { useEffect, useState } from 'react';
import { IconButton, Badge, Menu, MenuItem, Typography } from '@mui/material';
import NotificationsIcon from '@mui/icons-material/Notifications';
import { fetchNotifications, markNotificationRead } from '../services/api';

export default function NotificationBell() {
  const [anchorEl, setAnchorEl] = useState(null);
  const [notifications, setNotifications] = useState([]);
  const [unread, setUnread] = useState(0);

  const loadNotifications = async () => {
    try {
      const res = await fetchNotifications();
      setNotifications(res.data.notifications || []);
      setUnread((res.data.notifications || []).filter(n => !n.is_read).length);
    } catch {}
  };

  useEffect(() => {
    loadNotifications();
    const interval = setInterval(loadNotifications, 15000); // Poll every 15s
    return () => clearInterval(interval);
  }, []);

  const handleOpen = e => setAnchorEl(e.currentTarget);
  const handleClose = () => setAnchorEl(null);

  const handleMarkRead = async notif_id => {
    await markNotificationRead(notif_id);
    loadNotifications();
  };

  return (
    <>
      <IconButton color="inherit" onClick={handleOpen}>
        <Badge badgeContent={unread} color="error">
          <NotificationsIcon />
        </Badge>
      </IconButton>
      <Menu anchorEl={anchorEl} open={Boolean(anchorEl)} onClose={handleClose}>
        {notifications.length === 0 ? (
          <MenuItem><Typography>No notifications</Typography></MenuItem>
        ) : notifications.map(n => (
          <MenuItem key={n.notif_id} onClick={() => handleMarkRead(n.notif_id)} selected={!n.is_read}>
            <Typography variant="body2" color={n.is_read ? 'text.secondary' : 'primary'}>{n.message}</Typography>
          </MenuItem>
        ))}
      </Menu>
    </>
  );
}
