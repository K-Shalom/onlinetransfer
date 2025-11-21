import React from 'react';
import { Box, Paper, Typography } from '@mui/material';
import { BarChart, Bar, XAxis, YAxis, Tooltip, ResponsiveContainer, PieChart, Pie, Cell } from 'recharts';

const playerStats = [
  { name: 'Forwards', value: 4 },
  { name: 'Midfielders', value: 3 },
  { name: 'Defenders', value: 2 },
  { name: 'Goalkeepers', value: 1 },
];

const transferData = [
  { name: 'Completed', count: 5 },
  { name: 'Negotiation', count: 2 },
  { name: 'Initiated', count: 3 },
];

const COLORS = ['#0088FE', '#00C49F', '#FFBB28', '#FF8042'];

export default function DashboardCharts() {
  return (
    <Box display="flex" gap={3} flexWrap="wrap" mt={2}>
      <Paper sx={{ p: 2, flex: 1, minWidth: 300 }}>
        <Typography variant="h6" mb={2}>Player Positions</Typography>
        <ResponsiveContainer width="100%" height={200}>
          <PieChart>
            <Pie data={playerStats} dataKey="value" nameKey="name" cx="50%" cy="50%" outerRadius={60} label>
              {playerStats.map((entry, index) => (
                <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
              ))}
            </Pie>
            <Tooltip />
          </PieChart>
        </ResponsiveContainer>
      </Paper>
      <Paper sx={{ p: 2, flex: 1, minWidth: 300 }}>
        <Typography variant="h6" mb={2}>Transfers Overview</Typography>
        <ResponsiveContainer width="100%" height={200}>
          <BarChart data={transferData}>
            <XAxis dataKey="name" />
            <YAxis />
            <Tooltip />
            <Bar dataKey="count" fill="#1976d2" />
          </BarChart>
        </ResponsiveContainer>
      </Paper>
    </Box>
  );
}
