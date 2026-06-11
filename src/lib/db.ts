import mysql from 'mysql2/promise';
import dotenv from 'dotenv';

dotenv.config();

let pool: mysql.Pool | null = null;

export function getDb() {
  if (!pool) {
    const config = {
      host: process.env.DB_HOST || 'localhost',
      user: process.env.DB_USER || 'root',
      password: process.env.DB_PASSWORD || '',
      database: process.env.DB_NAME || 'bumdes_db',
      port: Number(process.env.DB_PORT) || 3306,
      waitForConnections: true,
      connectionLimit: 10,
      queueLimit: 0,
    };

    try {
      pool = mysql.createPool(config);
      console.log('MySQL Pool created successfully');
    } catch (error) {
      console.error('Error creating MySQL Pool:', error);
      throw error;
    }
  }
  return pool;
}

// Helper to execute queries
export async function query(sql: string, params?: any[]) {
  const db = getDb();
  try {
    const [results] = await db.execute(sql, params);
    return results;
  } catch (error) {
    console.error('Database query error:', error);
    throw error;
  }
}
