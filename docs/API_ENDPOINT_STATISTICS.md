
# Dokumentasi API - Statistik Order Admin

## 1. Informasi Endpoint

| Komponen | Keterangan |
|---|---|
| Nama | Statistik Order Admin |
| Method | GET |
| URL | https://laravel-online-sales-109062500112.vercel.app/api/v1/admin/order-statistics |
| Authorization | Bearer Token (Admin) |
| Content-Type | application/json |
| Request Body | Tidak ada |

## 2. Authorization

Endpoint hanya dapat diakses oleh pengguna yang telah terautentikasi dan memiliki role Administrator.

Header:

```http
Authorization: Bearer <ADMIN_TOKEN>
Accept: application/json
```

## 3. Request Body

Tidak ada request body karena endpoint menggunakan method GET.

## 4. Response Sukses

HTTP Status: 200 OK

Response berisi statistik pesanan dengan struktur:

- `total_orders`: jumlah keseluruhan pesanan.
- `orders_by_status`: jumlah pesanan berdasarkan status, yaitu pending, confirmed, processed, shipped, completed, dan cancelled.

Lampirkan screenshot response aktual dari Postman Production pada bagian ini.

## 5. Response Error

### Unauthorized

HTTP Status: 401 Unauthorized

Terjadi ketika request dikirim tanpa token atau menggunakan token tidak valid.

Lampirkan response aktual dari pengujian Postman tanpa token.

### Forbidden

HTTP Status: 403 Forbidden

Terjadi ketika pengguna berhasil login tetapi tidak memiliki role Administrator.

Lampirkan response aktual dari pengujian menggunakan akun non-Admin.

## 6. Kesimpulan

Endpoint Statistik Order Admin berhasil diimplementasikan menggunakan method GET dengan autentikasi Bearer Token dan pembatasan hak akses Administrator. Endpoint menyediakan informasi jumlah pesanan serta pengelompokan pesanan berdasarkan statusnya.