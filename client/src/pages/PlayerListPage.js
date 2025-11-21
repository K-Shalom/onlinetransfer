import React, { useEffect, useState } from 'react';
import { Box, Typography, TextField, IconButton, Button, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Checkbox, TablePagination, Paper, CircularProgress } from '@mui/material';
import DeleteIcon from '@mui/icons-material/Delete';
import SearchIcon from '@mui/icons-material/Search';
import Loader from '../components/Loader';
import { toast } from 'react-toastify';
import { getPlayers, batchDeletePlayers } from '../services/api';

export default function PlayerListPage() {
  const [players, setPlayers] = useState([]);
  const [selected, setSelected] = useState([]);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(10);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(false);
  const [sort, setSort] = useState('created_at');
  const [order, setOrder] = useState('desc');

  const fetchPlayers = async () => {
    setLoading(true);
    try {
      const params = { search, page: page + 1, limit: rowsPerPage, sort, order };
      const res = await getPlayers(params);
      setPlayers(res.data.players);
      setTotal(res.data.total);
    } catch (err) {
      toast.error('Failed to fetch players.');
    }
    setLoading(false);
  };

  useEffect(() => {
    fetchPlayers();
    // eslint-disable-next-line
  }, [search, page, rowsPerPage, sort, order]);

  const handleSelectAll = e => {
    setSelected(e.target.checked ? players.map(p => p.player_id) : []);
  };

  const handleSelect = id => {
    setSelected(selected.includes(id) ? selected.filter(s => s !== id) : [...selected, id]);
  };

  const handleBatchDelete = async () => {
    if (selected.length === 0) return;
    setLoading(true);
    try {
      const res = await batchDeletePlayers(selected);
      toast[res.data.success ? 'success' : 'error'](`Deleted ${res.data.deleted} players.`);
      setSelected([]);
      fetchPlayers();
    } catch (err) {
      toast.error('Batch delete failed.');
    }
    setLoading(false);
  };

  return (
    <Box p={3}>
      <Typography variant="h4" mb={2}>Players</Typography>
      <Box display="flex" alignItems="center" mb={2}>
        <TextField label="Search" value={search} onChange={e => setSearch(e.target.value)} size="small" sx={{ mr: 2 }} />
        <IconButton color="primary" onClick={fetchPlayers}><SearchIcon /></IconButton>
        <Button variant="contained" color="error" startIcon={<DeleteIcon />} onClick={handleBatchDelete} disabled={selected.length === 0 || loading} sx={{ ml: 2 }}>
          Delete Selected
        </Button>
      </Box>
      <Paper>
        {loading ? <Loader /> : (
          <TableContainer>
            <Table>
              <TableHead>
                <TableRow>
                  <TableCell padding="checkbox">
                    <Checkbox checked={selected.length === players.length && players.length > 0} onChange={handleSelectAll} />
                  </TableCell>
                  <TableCell>Name</TableCell>
                  <TableCell>Nationality</TableCell>
                  <TableCell>Position</TableCell>
                  <TableCell>Market Value</TableCell>
                  <TableCell>Status</TableCell>
                  <TableCell>Created At</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {players.map(player => (
                  <TableRow key={player.player_id} selected={selected.includes(player.player_id)}>
                    <TableCell padding="checkbox">
                      <Checkbox checked={selected.includes(player.player_id)} onChange={() => handleSelect(player.player_id)} />
                    </TableCell>
                    <TableCell>{player.name}</TableCell>
                    <TableCell>{player.nationality}</TableCell>
                    <TableCell>{player.position}</TableCell>
                    <TableCell>{player.market_value}</TableCell>
                    <TableCell>{player.status}</TableCell>
                    <TableCell>{player.created_at}</TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
        )}
        <TablePagination
          component="div"
          count={total}
          page={page}
          onPageChange={(e, newPage) => setPage(newPage)}
          rowsPerPage={rowsPerPage}
          onRowsPerPageChange={e => { setRowsPerPage(parseInt(e.target.value, 10)); setPage(0); }}
        />
      </Paper>
    </Box>
  );
}
