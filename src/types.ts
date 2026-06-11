/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

export type ArmadaType = 'Tanki CPO' | 'Bak Terbuka' | 'Double Cabin';

export interface Armada {
  id: string;
  plateNumber: string;
  type: ArmadaType;
  maxCapacity: number;
  serviceDate: string;
  taxDate: string;
  status: 'Available' | 'Maintenance' | 'On Road';
}

export type LoadType = 'CPO' | 'Limbah Pabrik' | 'Jangkos' | 'Kernel';

export interface SuratJalan {
  id: string;
  armadaId: string;
  driverName: string;
  loadType: LoadType;
  weightBruto: number;
  weightTara: number;
  weightNetto: number;
  destination: string;
  status: 'In Transit' | 'Completed';
  deliveryDate: string;
}

export interface Booking {
  id: string;
  vehicleId: string;
  userId: string;
  userName: string;
  startDate: string;
  endDate: string;
  purpose: string;
}

export type ProductType = 'Bungkil Sawit' | 'Beras';

export interface InventoryLog {
  id: string;
  productType: ProductType;
  type: 'IN' | 'OUT';
  quantity: number;
  timestamp: string;
}

export interface WarehouseStock {
  id: string;
  productType: ProductType;
  currentStock: number;
  minStock: number;
}

export type BRILinkTransactionType = 'Tarik Tunai' | 'Transfer' | 'Pembayaran Tagihan/Token';

export interface BRILinkTransaction {
  id: string;
  type: BRILinkTransactionType;
  amount: number;
  adminFee: number;
  total: number;
  timestamp: string;
  status: string;
}

export interface BRILinkSummary {
  cashBalance: number;
  bankBalance: number;
  lastReconDate: string;
}
