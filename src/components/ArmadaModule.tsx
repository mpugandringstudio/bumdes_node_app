/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState } from 'react';
import { Truck, Plus, Search, Calendar as CalendarIcon, FileText, CheckCircle2, Settings } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger, DialogFooter } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Armada, SuratJalan, Booking } from '../types';

export default function ArmadaModule() {
  const [armadas, setArmadas] = useState<Armada[]>([
    { id: '1', plateNumber: 'BA 1234 XY', type: 'Tanki CPO', maxCapacity: 8000, serviceDate: '2024-06-15', taxDate: '2024-12-20', status: 'Available' },
    { id: '2', plateNumber: 'BA 5678 ZY', type: 'Bak Terbuka', maxCapacity: 5000, serviceDate: '2024-05-10', taxDate: '2025-01-05', status: 'On Road' },
    { id: '3', plateNumber: 'BA 9012 BZ', type: 'Double Cabin', maxCapacity: 1000, serviceDate: '2024-07-01', taxDate: '2024-11-12', status: 'Available' },
  ]);

  const [suratJalans, setSuratJalans] = useState<SuratJalan[]>([
    { id: 'SJ001', armadaId: '1', driverName: 'Budi Santoso', loadType: 'CPO', weightBruto: 12000, weightTara: 4000, weightNetto: 8000, destination: 'PT. Sawit Jaya', status: 'In Transit', deliveryDate: new Date().toISOString() },
    { id: 'SJ002', armadaId: '2', driverName: 'Andi Wijaya', loadType: 'Jangkos', weightBruto: 9000, weightTara: 4000, weightNetto: 5000, destination: 'Kebun Plasma B', status: 'Completed', deliveryDate: new Date().toISOString() },
  ]);

  const [newSJ, setNewSJ] = useState<Partial<SuratJalan>>({
    armadaId: '',
    driverName: '',
    loadType: 'CPO',
    weightBruto: 0,
    weightTara: 0,
    destination: '',
    status: 'In Transit'
  });

  const handleCreateSJ = () => {
    if (!newSJ.armadaId || !newSJ.driverName || !newSJ.destination) return;

    const sj: SuratJalan = {
      id: `SJ${Math.floor(Math.random() * 1000).toString().padStart(3, '0')}`,
      armadaId: newSJ.armadaId!,
      driverName: newSJ.driverName!,
      loadType: newSJ.loadType! as any,
      weightBruto: Number(newSJ.weightBruto),
      weightTara: Number(newSJ.weightTara),
      weightNetto: Number(newSJ.weightBruto) - Number(newSJ.weightTara),
      destination: newSJ.destination!,
      status: 'In Transit',
      deliveryDate: new Date().toISOString()
    };

    setSuratJalans([sj, ...suratJalans]);
    
    // Update armada status to 'On Road'
    setArmadas(prev => prev.map(a => a.id === sj.armadaId ? { ...a, status: 'On Road' } : a));
    
    setOpenSJDialog(false);
    setNewSJ({
      armadaId: '',
      driverName: '',
      loadType: 'CPO',
      weightBruto: 0,
      weightTara: 0,
      destination: '',
      status: 'In Transit'
    });
  };

  const [openSJDialog, setOpenSJDialog] = useState(false);

  return (
    <div className="space-y-8">
      <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <h2 className="text-2xl font-bold text-slate-800 flex items-center gap-3">
          <span className="w-2 h-8 bg-indigo-500 rounded-full"></span> 
          Logistik & Armada
        </h2>
        <div className="flex gap-2">
          <Button className="bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg shadow-indigo-100 py-6 px-6 rounded-xl font-bold flex gap-2">
            <Plus className="h-5 w-5" /> TAMBAH UNIT
          </Button>
        </div>
      </div>

      <Tabs defaultValue="armada" className="w-full">
        <TabsList className="bg-white p-1 border shadow-sm rounded-xl mb-8">
          <TabsTrigger value="armada" className="gap-2 px-6 py-2.5 rounded-lg data-[state=active]:bg-indigo-600 data-[state=active]:text-white font-bold transition-all">
            <Truck className="h-4 w-4" /> <span className="hidden sm:inline">Master Armada</span>
          </TabsTrigger>
          <TabsTrigger value="logistik" className="gap-2 px-6 py-2.5 rounded-lg data-[state=active]:bg-indigo-600 data-[state=active]:text-white font-bold transition-all">
            <FileText className="h-4 w-4" /> <span className="hidden sm:inline">Surat Jalan</span>
          </TabsTrigger>
          <TabsTrigger value="booking" className="gap-2 px-6 py-2.5 rounded-lg data-[state=active]:bg-indigo-600 data-[state=active]:text-white font-bold transition-all">
            <CalendarIcon className="h-4 w-4" /> <span className="hidden sm:inline">Booking Unit</span>
          </TabsTrigger>
        </TabsList>

        {/* Master Armada Tab */}
        <TabsContent value="armada" className="space-y-4">
          <Card className="border-slate-200 overflow-hidden rounded-xl shadow-sm">
            <CardHeader className="flex flex-row items-center justify-between border-b bg-slate-50/50 py-4 px-6">
              <div>
                <CardTitle className="text-xs font-bold uppercase tracking-widest text-slate-500">Database Unit</CardTitle>
                <CardDescription className="text-[10px] font-mono text-slate-400 mt-1 uppercase">Total {armadas.length} Armada Terdaftar</CardDescription>
              </div>
              <div className="relative w-64 hidden md:block">
                <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-300" />
                <Input placeholder="Cari Plat..." className="pl-10 bg-white border-slate-200 h-10 rounded-lg shadow-inner" />
              </div>
            </CardHeader>
            <CardContent className="p-0">
              <Table>
                <TableHeader className="bg-slate-50/80">
                  <TableRow className="border-none">
                    <TableHead className="pl-6 font-bold uppercase text-[10px] tracking-widest text-slate-400">Kendaraan</TableHead>
                    <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Tipe</TableHead>
                    <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Muatan Max</TableHead>
                    <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Pajak</TableHead>
                    <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Status</TableHead>
                    <TableHead className="text-right pr-6 font-bold uppercase text-[10px] tracking-widest text-slate-400">Kelola</TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {armadas.map((armada) => (
                    <TableRow key={armada.id} className="hover:bg-indigo-50/20 transition-colors border-slate-100">
                      <TableCell className="pl-6 font-black tracking-tight text-slate-700">{armada.plateNumber}</TableCell>
                      <TableCell className="text-[11px] uppercase font-bold text-slate-400">{armada.type}</TableCell>
                      <TableCell className="font-mono text-sm font-bold italic">{armada.maxCapacity.toLocaleString('id-ID')} Kg</TableCell>
                      <TableCell className="text-xs text-slate-500 font-medium">{armada.taxDate}</TableCell>
                      <TableCell>
                        <Badge variant={armada.status === 'Available' ? 'outline' : armada.status === 'On Road' ? 'default' : 'destructive'} 
                               className={`text-[9px] px-3 py-0.5 uppercase font-black tracking-tighter ${armada.status === 'Available' ? 'bg-green-100 text-green-700 border-green-200' : armada.status === 'On Road' ? 'bg-indigo-600 text-white' : 'bg-red-100 text-red-700 border-red-200'}`}>
                          {armada.status === 'Available' ? 'Tersedia' : armada.status === 'On Road' ? 'Di Jalan' : 'Service'}
                        </Badge>
                      </TableCell>
                      <TableCell className="text-right pr-6">
                        <Button variant="ghost" size="icon" className="h-10 w-10 text-slate-300 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg">
                          <Settings className="h-4 w-4" />
                        </Button>
                      </TableCell>
                    </TableRow>
                  ))}
                </TableBody>
              </Table>
            </CardContent>
          </Card>
        </TabsContent>

        {/* Logistik / Surat Jalan Tab */}
        <TabsContent value="logistik" className="space-y-4">
          <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
            <Card className="md:col-span-3 border-slate-200 shadow-sm rounded-xl overflow-hidden">
              <CardHeader className="flex flex-row items-center justify-between border-b bg-slate-50/50 py-4 px-6">
                <CardTitle className="text-sm font-bold uppercase tracking-widest text-slate-500">Log Pengiriman</CardTitle>
                <Dialog open={openSJDialog} onOpenChange={setOpenSJDialog}>
                  <DialogTrigger
                    render={
                      <Button variant="default" size="sm" className="gap-2 bg-indigo-600 hover:bg-indigo-700 font-bold px-4">
                        <Plus className="h-4 w-4" /> BUAT BARU
                      </Button>
                    }
                  />
                  <DialogContent className="max-w-2xl bg-white border-none shadow-2xl rounded-2xl p-0 overflow-hidden">
                    <div className="bg-slate-900 text-white p-6">
                      <DialogHeader>
                        <DialogTitle className="text-2xl font-black">Form Surat Jalan</DialogTitle>
                        <CardDescription className="text-slate-400 text-xs">Penerbitan surat jalan resmi BUMDes Digital</CardDescription>
                      </DialogHeader>
                    </div>
                    <div className="p-8 space-y-6">
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div className="space-y-2">
                          <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Unit Kendaraan</Label>
                          <Select onValueChange={(v) => setNewSJ(prev => ({ ...prev, armadaId: v }))}>
                            <SelectTrigger className="bg-slate-50 border-slate-200 h-12 rounded-xl focus:ring-0 focus:border-indigo-500"><SelectValue placeholder="Pilih unit ready" /></SelectTrigger>
                            <SelectContent className="bg-white border-slate-200 rounded-xl">
                              {armadas.filter(a => a.status === 'Available').map(a => <SelectItem key={a.id} value={a.id}>{a.plateNumber} ({a.type})</SelectItem>)}
                            </SelectContent>
                          </Select>
                        </div>
                        <div className="space-y-2">
                          <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Nama Personal Supir</Label>
                          <Input placeholder="Supir penanggung jawab" className="bg-slate-50 border-slate-200 h-12 rounded-xl" onChange={(e) => setNewSJ(prev => ({ ...prev, driverName: e.target.value }))} />
                        </div>
                        <div className="space-y-2">
                          <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Jenis Komoditas</Label>
                          <Select onValueChange={(v) => setNewSJ(prev => ({ ...prev, loadType: v as any }))}>
                            <SelectTrigger className="bg-slate-50 border-slate-200 h-12 rounded-xl"><SelectValue placeholder="Pilih muatan" /></SelectTrigger>
                            <SelectContent className="bg-white">
                              <SelectItem value="CPO">Tanki CPO</SelectItem>
                              <SelectItem value="Limbah Pabrik">Limbah Pabrik</SelectItem>
                              <SelectItem value="Jangkos">Jangkos</SelectItem>
                              <SelectItem value="Kernel">Kernel Sawit</SelectItem>
                            </SelectContent>
                          </Select>
                        </div>
                        <div className="space-y-2">
                          <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Lokasi Tujuan</Label>
                          <Input placeholder="Alamat Bongkar" className="bg-slate-50 border-slate-200 h-12 rounded-xl" onChange={(e) => setNewSJ(prev => ({ ...prev, destination: e.target.value }))} />
                        </div>
                        <div className="space-y-2">
                          <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Bruto (Kg)</Label>
                          <Input type="number" placeholder="0" className="bg-slate-50 border-slate-200 h-12 rounded-xl font-bold" onChange={(e) => setNewSJ(prev => ({ ...prev, weightBruto: Number(e.target.value) }))} />
                        </div>
                        <div className="space-y-2">
                          <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Tara (Kg)</Label>
                          <Input type="number" placeholder="0" className="bg-slate-50 border-slate-200 h-12 rounded-xl font-bold" onChange={(e) => setNewSJ(prev => ({ ...prev, weightTara: Number(e.target.value) }))} />
                        </div>
                      </div>
                      
                      <div className="bg-indigo-600 rounded-2xl p-6 text-white flex justify-between items-center shadow-lg shadow-indigo-200">
                        <div>
                          <p className="text-[10px] uppercase font-black opacity-75 tracking-widest">Estimasi Muatan Netto</p>
                          <p className="text-4xl font-black">{(Number(newSJ.weightBruto || 0) - Number(newSJ.weightTara || 0)).toLocaleString('id-ID')} <span className="text-lg opacity-50">Kg</span></p>
                        </div>
                        <Button type="button" className="bg-white text-indigo-600 hover:bg-slate-50 px-10 h-14 rounded-xl font-black text-sm uppercase shadow-xl" onClick={handleCreateSJ}>SIMPAN & TERBITKAN</Button>
                      </div>
                    </div>
                  </DialogContent>
                </Dialog>
              </CardHeader>
              <CardContent className="p-0">
                <Table>
                  <TableHeader className="bg-slate-50/80">
                    <TableRow className="border-none">
                      <TableHead className="pl-6 font-bold uppercase text-[10px] tracking-widest text-slate-400">Surat Jalan</TableHead>
                      <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Unit</TableHead>
                      <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Muatan</TableHead>
                      <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Netto</TableHead>
                      <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Status</TableHead>
                    </TableRow>
                  </TableHeader>
                  <TableBody>
                    {suratJalans.map((sj) => (
                      <TableRow key={sj.id} className="hover:bg-slate-50/50 transition-colors border-slate-100">
                        <TableCell className="pl-6 font-mono text-[10px] font-bold text-indigo-400">#{sj.id}</TableCell>
                        <TableCell className="text-xs font-black text-slate-700">{armadas.find(a => a.id === sj.armadaId)?.plateNumber}</TableCell>
                        <TableCell><Badge variant="outline" className="text-[9px] uppercase font-black border-slate-200 text-slate-500 whitespace-nowrap">{sj.loadType}</Badge></TableCell>
                        <TableCell className="text-sm font-bold italic">{sj.weightNetto.toLocaleString('id-ID')} Kg</TableCell>
                        <TableCell>
                          <Badge variant={sj.status === 'Completed' ? 'outline' : 'default'}
                                 className={`text-[9px] uppercase font-black tracking-widest ${sj.status === 'Completed' ? 'bg-indigo-50 text-indigo-600 border-indigo-200' : 'bg-amber-100 text-amber-700 border-amber-200'}`}>
                            {sj.status === 'Completed' ? 'Tiba' : 'In Transit'}
                          </Badge>
                        </TableCell>
                      </TableRow>
                    ))}
                  </TableBody>
                </Table>
              </CardContent>
            </Card>
            
            <Card className="border-slate-200 shadow-sm rounded-xl overflow-hidden self-start">
              <CardHeader className="bg-slate-50/50 border-b">
                <CardTitle className="text-xs font-black uppercase text-slate-500 tracking-widest">Log Tonase</CardTitle>
                <CardDescription className="text-[10px]">Statistik Bulan Mei</CardDescription>
              </CardHeader>
              <CardContent className="space-y-6 pt-6">
                <div className="space-y-2">
                  <div className="flex justify-between items-center text-[10px] font-black uppercase tracking-widest">
                    <span className="text-slate-400">CPO (Minyak Sawit)</span>
                    <span className="text-slate-800">128 Ton</span>
                  </div>
                  <div className="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    <div className="bg-indigo-600 h-full w-[70%]" style={{ width: '70%' }}></div>
                  </div>
                </div>
                
                <div className="space-y-2">
                  <div className="flex justify-between items-center text-[10px] font-black uppercase tracking-widest">
                    <span className="text-slate-400">Limbah / Jangkos</span>
                    <span className="text-slate-800">84 Ton</span>
                  </div>
                  <div className="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    <div className="bg-emerald-500 h-full w-[45%]" style={{ width: '45%' }}></div>
                  </div>
                </div>
              </CardContent>
            </Card>
          </div>
        </TabsContent>

        {/* Booking Tab */}
        <TabsContent value="booking" className="space-y-4">
          <Card className="border-slate-200 shadow-sm rounded-xl overflow-hidden">
            <CardHeader className="bg-slate-50/50 border-b">
              <CardTitle className="text-sm font-bold uppercase tracking-widest text-slate-500 flex items-center gap-2">
                <CalendarIcon className="h-4 w-4" /> Reservasi Double Cabin
              </CardTitle>
              <CardDescription className="text-[10px] uppercase font-bold text-slate-400">Peminjaman Kendaraan Operasional Lintas Divisi</CardDescription>
            </CardHeader>
            <CardContent className="p-8">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div className="space-y-6">
                  <h3 className="font-black text-slate-800 uppercase text-xs tracking-widest flex items-center gap-2">
                    <span className="w-1 h-4 bg-indigo-500 rounded-full"></span> Form Booking
                  </h3>
                  <div className="grid gap-6">
                    <div className="space-y-2">
                      <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Pilih Kendaraan</Label>
                      <Select>
                        <SelectTrigger className="bg-slate-50 border-slate-200 h-12 rounded-xl"><SelectValue placeholder="Pilih unit" /></SelectTrigger>
                        <SelectContent className="bg-white">
                          <SelectItem value="dc-1">BA 9012 BZ (DC 01)</SelectItem>
                          <SelectItem value="dc-2">BA 3456 CZ (DC 02)</SelectItem>
                        </SelectContent>
                      </Select>
                    </div>
                    <div className="grid grid-cols-2 gap-4">
                      <div className="space-y-2">
                        <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Tgl Mulai</Label>
                        <Input type="date" className="bg-slate-50 border-slate-200 h-10 rounded-xl" />
                      </div>
                      <div className="space-y-2">
                        <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Tgl Selesai</Label>
                        <Input type="date" className="bg-slate-50 border-slate-200 h-10 rounded-xl" />
                      </div>
                    </div>
                    <div className="space-y-2">
                      <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Keperluan / Divisi</Label>
                      <Input placeholder="Contoh: Dinas Luar, Antar Tamu" className="bg-slate-50 border-slate-200 h-12 rounded-xl" />
                    </div>
                    <Button className="w-full h-14 bg-indigo-600 hover:bg-indigo-700 rounded-xl font-black uppercase text-sm shadow-xl shadow-indigo-100">SUBMIT PESANAN</Button>
                  </div>
                </div>
                <div className="space-y-6 md:border-l md:pl-12">
                  <h3 className="font-black text-slate-800 uppercase text-xs tracking-widest flex items-center gap-2">
                    <span className="w-1 h-4 bg-amber-500 rounded-full"></span> Jadwal Terpakai
                  </h3>
                  <div className="space-y-4">
                    <div className="p-4 bg-slate-50 border-slate-100 rounded-2xl flex gap-4">
                      <div className="h-10 w-10 bg-white shadow-sm rounded-xl flex items-center justify-center text-slate-400 font-black text-xs">20<br/>MEI</div>
                      <div>
                        <p className="font-black text-slate-700 text-sm">Rapat Dinas Kabupaten</p>
                        <p className="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Oleh: Pak Kades · BA 9012 BZ</p>
                      </div>
                    </div>
                    <div className="p-4 bg-slate-50 border-slate-100 rounded-2xl flex gap-4">
                      <div className="h-10 w-10 bg-white shadow-sm rounded-xl flex items-center justify-center text-slate-400 font-black text-xs">19<br/>MEI</div>
                      <div>
                        <p className="font-black text-slate-700 text-sm">Operasional Harian BUMDes</p>
                        <p className="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Oleh: Sekretaris · BA 3456 CZ</p>
                      </div>
                    </div>
                  </div>
                  <div className="mt-8 p-4 bg-indigo-50/50 rounded-xl border border-indigo-100 text-[11px] text-indigo-700 font-medium italic">
                    * Harap melakukan konfirmasi via WhatsApp ke admin armada setelah membuat booking.
                  </div>
                </div>
              </div>
            </CardContent>
          </Card>
        </TabsContent>
      </Tabs>
    </div>
  );
}
