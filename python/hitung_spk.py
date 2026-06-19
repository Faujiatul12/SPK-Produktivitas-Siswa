# python/hitung_spk.py
import sys
import numpy as np
import pandas as pd
from sklearn.cluster import KMeans
from database_config import get_db_connection

def main():
    if len(sys.argv) < 2:
        print("Error: ID Kelas tidak disertakan.")
        sys.exit(1)
        
    id_kelas = sys.argv[1]
    
    try:
        conn = get_db_connection()
        cursor = conn.cursor(dictionary=True)
    except Exception as e:
        print(f"Error Koneksi Database: {e}")
        sys.exit(1)
    
    # 1. Ambil Bobot Kriteria dari Database (Hasil AHP)
    cursor.execute("SELECT id_kriteria, bobot, tipe FROM kriteria ORDER BY id_kriteria ASC")
    kriteria_data = cursor.fetchall()
    bobot = np.array([k['bobot'] for k in kriteria_data])
    tipe_kriteria = [k['tipe'] for k in kriteria_data]
    
    # 2. Ambil Data Siswa dan Nilainya berdasarkan id_kelas
    query = """
        SELECT s.id_siswa, s.nama_siswa, n.C1, n.C2, n.C3, n.C4, n.C5 
        FROM siswa s
        JOIN nilai_siswa n ON s.id_siswa = n.id_siswa
        WHERE s.id_kelas = %s
    """
    cursor.execute(query, (id_kelas,))
    siswa_data = cursor.fetchall()
    
    if not siswa_data:
        print(f"Tidak ada data siswa untuk ID Kelas {id_kelas}")
        cursor.close()
        conn.close()
        sys.exit(0)
        
    df = pd.DataFrame(siswa_data)
    id_siswa_list = df['id_siswa'].tolist()
    
    # Matriks keputusan X (C1 sampai C5)
    X = df[['C1', 'C2', 'C3', 'C4', 'C5']].values.astype(float)
    
    # ==================== PROSES TOPSIS ====================
    # a. Normalisasi Matriks Pembagi (Euclidean)
    pembagi = np.sqrt(np.sum(X**2, axis=0))
    pembagi[pembagi == 0] = 1.0  # Mencegah division by zero
    R = X / pembagi
    
    # b. Matriks Ternormalisasi Terbobot (Y)
    Y = R * bobot
    
    # c. Menentukan Solusi Ideal Positif (A+) dan Negatif (A-)
    A_pos = []
    A_neg = []
    for i in range(len(tipe_kriteria)):
        if tipe_kriteria[i] == 'benefit':
            A_pos.append(np.max(Y[:, i]))
            A_neg.append(np.min(Y[:, i]))
        else:
            A_pos.append(np.min(Y[:, i]))
            A_neg.append(np.max(Y[:, i]))
            
    A_pos = np.array(A_pos)
    A_neg = np.array(A_neg)
    
    # d. Jarak ke Solusi Ideal Positif (D+) dan Negatif (D-)
    D_pos = np.sqrt(np.sum((Y - A_pos)**2, axis=1))
    D_neg = np.sqrt(np.sum((Y - A_neg)**2, axis=1))
    
    # e. Nilai Preferensi (V)
    total_d = D_pos + D_neg
    total_d[total_d == 0] = 1.0
    V = D_neg / total_d
    
    df['nilai_v'] = V
    df['ranking'] = df['nilai_v'].rank(ascending=False, method='min').astype(int)
    
    # ==================== PROSES K-MEANS ====================
    jumlah_siswa = len(df)
    
    if jumlah_siswa >= 10:
        n_clusters = 3
    elif jumlah_siswa >= 3:
        n_clusters = 2
    else:
        n_clusters = 1
        
    if n_clusters > 1:
        fitur_kmeans = df[['nilai_v']].values
        kmeans = KMeans(n_clusters=n_clusters, init='k-means++', random_state=42, n_init=10)
        df['cluster_id'] = kmeans.fit_predict(fitur_kmeans)
        
        # Urutkan label berdasarkan nilai rata-rata V di centroid
        centroids = kmeans.cluster_centers_.flatten()
        idx_sorted_centroids = np.argsort(centroids)
        
        if n_clusters == 3:
            mapping = {
                idx_sorted_centroids[2]: "Produktif",
                idx_sorted_centroids[1]: "Cukup Produktif",
                idx_sorted_centroids[0]: "Kurang Produktif"
            }
        else:
            mapping = {
                idx_sorted_centroids[1]: "Produktif",
                idx_sorted_centroids[0]: "Kurang Produktif"
            }
            
        df['cluster_label'] = df['cluster_id'].map(mapping)
    else:
        df['cluster_label'] = "Data Kurang (K-Means Lewat)"

    # ==================== SIMPAN KE DATABASE ====================
    id_siswa_str = ",".join([str(i) for i in id_siswa_list])
    if id_siswa_str:
        cursor.execute(f"DELETE FROM hasil_spk WHERE id_siswa IN ({id_siswa_str})")
        conn.commit()
        
    insert_query = """
        INSERT INTO hasil_spk (id_siswa, nilai_v, ranking, cluster_label) 
        VALUES (%s, %s, %s, %s)
    """
    
    for _, row in df.iterrows():
        cursor.execute(insert_query, (int(row['id_siswa']), float(row['nilai_v']), int(row['ranking']), row['cluster_label']))
        
    conn.commit()
    cursor.close()
    conn.close()
    print("Success")

if __name__ == "__main__":
    main()
