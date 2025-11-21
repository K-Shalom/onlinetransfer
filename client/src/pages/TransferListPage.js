import React, { useEffect, useState } from 'react';
import { Box, Typography, TextField, IconButton, Button, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Checkbox, TablePagination, Paper } from '@mui/material';
import DeleteIcon from '@mui/icons-material/Delete';
import SearchIcon from '@mui/icons-material/Search';
import Loader from '../components/Loader';
import { toast } from 'react-toastify';
import { getTransfers, batchDeleteTransfers } from '../services/api';

export default function TransferListPage() {
  const [transfers, setTransfers] = useState([]);
  const [selected, setSelected] = useState([]);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(10);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(false);
  const [sort, setSort] = useState('created_at');
  const [order, setOrder] = useState('desc');

  const fetchTransfers = async () => {
    setLoading(true);
    try {
      const params = { search, page: page + 1, limit: rowsPerPage, sort, order };
      const res = await getTransfers(params);
      setTransfers(res.data.transfers);
      setTotal(res.data.total);
    } catch (err) {
      toast.error('Failed to fetch transfers.');
    }
    setLoading(false);
  };

  useEffect(() => {
    fetchTransfers();
    // eslint-disable-next-line
  }, [search, page, rowsPerPage, sort, order]);

  const handleSelectAll = e => {
    setSelected(e.target.checked ? transfers.map(t => t.transfer_id) : []);
  };

  const handleSelect = id => {
    setSelected(selected.includes(id) ? selected.filter(s => s !== id) : [...selected, id]);
  };

  const handleBatchDelete = async () => {
    if (selected.length === 0) return;
    setLoading(true);
    try {
      const res = await batchDeleteTransfers(selected);
      toast[res.data.success ? 'success' : 'error'](`Deleted ${res.data.deleted} transfers.`);
      setSelected([]);
      fetchTransfers();
    } catch (err) {
      toast.error('Batch delete failed.');
    }
    setLoading(false);
  };

  return (
    <Box p={3}>
      <Typography variant="h4" mb={2}>Transfers</Typography>
      <Box display="flex" alignItems="center" mb={2}>
        <TextField label="Search" value={search} onChange={e => setSearch(e.target.value)} size="small" sx={{ mr: 2 }} />
        <IconButton color="primary" onClick={fetchTransfers}><SearchIcon /></IconButton>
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
                    <Checkbox checked={selected.length === transfers.length && transfers.length > 0} onChange={handleSelectAll} />
                  </TableCell>
                  <TableCell>Player ID</TableCell>
                  <TableCell>Seller Club</TableCell>
                  <TableCell>Buyer Club</TableCell>
                  <TableCell>Type</TableCell>
                  <TableCell>Amount</TableCell>
                  <TableCell>Status</TableCell>
                  <TableCell>Created At</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {transfers.map(transfer => (
                  <TableRow key={transfer.transfer_id} selected={selected.includes(transfer.transfer_id)}>
                    <TableCell padding="checkbox">
                      <Checkbox checked={selected.includes(transfer.transfer_id)} onChange={() => handleSelect(transfer.transfer_id)} />
                    </TableCell>
                    <TableCell>{transfer.player_id}</TableCell>
                    <TableCell>{transfer.seller_club_id}</TableCell>
                    <TableCell>{transfer.buyer_club_id}</TableCell>
                    <TableCell>{transfer.type}</TableCell>
                    <TableCell>{transfer.amount}</TableCell>
                    <TableCell>{transfer.status}</TableCell>
                    <TableCell>{transfer.created_at}</TableCell>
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
