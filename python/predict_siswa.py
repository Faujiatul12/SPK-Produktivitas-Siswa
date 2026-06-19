import sys
import os
import pickle
import numpy as np
import pandas as pd
from database_config import get_db_connection

def main():
    id_kelas = sys.argv[1] if len(sys.argv) > 1 else '1'
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    
    cursor.execute("SELECT is_trained FROM status_model WHERE id = 1")
    if cursor.fetchone()['is_trained'] == 0:
        print("Model Belum Dilatih")
        return
        
    cursor.execute("SELECT * FROM model_topsis ORDER BY id_kriteria ASC")
    topsis_params = cursor.fetchall()
    pembagi = np.array([t['pembagi_euclidean'] for t in topsis_params])
    A_pos = np.array([t['solusi_ideal_positif'] for t in topsis_params])
    A_neg = np.array([t['solusi_ideal_negatif'] for t in topsis_params])
    
    cursor.execute("SELECT bobot FROM kriteria ORDER BY id_kriteria ASC")
    bobot = np.array([k['bobot'] for k in cursor.fetchall()])
    
    query = "SELECT s.id_siswa, n.C1, n.C2, n.C3, n.C4, n.C5 FROM siswa s JOIN nilai_siswa n ON s.id_siswa = n.id_siswa WHERE s.id_kelas = %s"
    cursor.execute(query, (id_kelas,))
    siswa_data = cursor.fetchall()
    
    if not siswa_data: return
        
    df = pd.DataFrame(siswa_data)
    X = df[['C1', 'C2', 'C3', 'C4', 'C5']].values.astype(float)
    
    R = X / pembagi
    Y = R * bobot
    D_pos = np.sqrt(np.sum((Y - A_pos)**2, axis=1))
    D_neg = np.sqrt(np.sum((Y - A_neg)**2, axis=1))
    total_d = D_pos + D_neg
    total_d[total_d == 0] = 1.0
    df['nilai_v'] = D_neg / total_d
    
    model_path = os.path.join(os.path.dirname(__file__), 'model_kmeans.pkl')
    with open(model_path, 'rb') as f:
        kmeans = pickle.load(f)
        
    df['cluster_id'] = kmeans.predict(df[['nilai_v']].values)
    centroids = kmeans.cluster_centers_.flatten()
    idx_sorted = np.argsort(centroids)
    
    if len(centroids) == 3:
        mapping = {idx_sorted[2]: "Produktif", idx_sorted[1]: "Cukup Produktif", idx_sorted[0]: "Kurang Produktif"}
    else:
        mapping = {idx_sorted[1]: "Produktif", idx_sorted[0]: "Kurang Produktif"}
        
    df['cluster_label'] = df['cluster_id'].map(mapping)
    df['ranking'] = df['nilai_v'].rank(ascending=False, method='min').astype(int)
    
    id_siswa_str = ",".join([str(i) for i in df['id_siswa'].tolist()])
    if id_siswa_str:
        cursor.execute(f"DELETE FROM hasil_spk WHERE id_siswa IN ({id_siswa_str})")
        
    for _, row in df.iterrows():
        cursor.execute("INSERT INTO hasil_spk (id_siswa, nilai_v, ranking, cluster_label) VALUES (%s, %s, %s, %s)",
                       (int(row['id_siswa']), float(row['nilai_v']), int(row['ranking']), row['cluster_label']))
        
    conn.commit()
    cursor.close()
    conn.close()
    print("Success_Predict")

if __name__ == "__main__":
    main()