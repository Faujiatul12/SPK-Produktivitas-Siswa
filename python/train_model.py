import os
import pickle
import numpy as np
import pandas as pd
from sklearn.cluster import KMeans
from datetime import datetime
from database_config import get_db_connection

def main():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    
    cursor.execute("SELECT id_kriteria, bobot, tipe FROM kriteria ORDER BY id_kriteria ASC")
    kriteria_data = cursor.fetchall()
    bobot = np.array([k['bobot'] for k in kriteria_data])
    tipe_kriteria = [k['tipe'] for k in kriteria_data]
    kriteria_ids = [k['id_kriteria'] for k in kriteria_data]
    
    query = """
        SELECT s.id_siswa, n.C1, n.C2, n.C3, n.C4, n.C5 
        FROM siswa s
        JOIN nilai_siswa n ON s.id_siswa = n.id_siswa
    """
    cursor.execute(query)
    siswa_data = cursor.fetchall()
    
    if len(siswa_data) < 3:
        print("Error: Minimal dibutuhkan 3 data siswa.")
        return
        
    df = pd.DataFrame(siswa_data)
    X = df[['C1', 'C2', 'C3', 'C4', 'C5']].values.astype(float)
    
    pembagi = np.sqrt(np.sum(X**2, axis=0))
    pembagi[pembagi == 0] = 1.0
    R = X / pembagi
    Y = R * bobot
    
    A_pos, A_neg = [], []
    for i in range(len(tipe_kriteria)):
        if tipe_kriteria[i] == 'benefit':
            A_pos.append(np.max(Y[:, i]))
            A_neg.append(np.min(Y[:, i]))
        else:
            A_pos.append(np.min(Y[:, i]))
            A_neg.append(np.max(Y[:, i]))
            
    A_pos = np.array(A_pos)
    A_neg = np.array(A_neg)
    
    cursor.execute("TRUNCATE TABLE model_topsis")
    for i, kid in enumerate(kriteria_ids):
        cursor.execute("""
            INSERT INTO model_topsis (id_kriteria, pembagi_euclidean, solusi_ideal_positif, solusi_ideal_negatif)
            VALUES (%s, %s, %s, %s)
        """, (kid, float(pembagi[i]), float(A_pos[i]), float(A_neg[i])))
        
    D_pos = np.sqrt(np.sum((Y - A_pos)**2, axis=1))
    D_neg = np.sqrt(np.sum((Y - A_neg)**2, axis=1))
    total_d = D_pos + D_neg
    total_d[total_d == 0] = 1.0
    V = D_neg / total_d
    df['nilai_v'] = V
    
    n_clusters = 3 if len(df) >= 10 else 2
    kmeans = KMeans(n_clusters=n_clusters, init='k-means++', random_state=42, n_init=10)
    kmeans.fit(df[['nilai_v']].values)
    
    model_path = os.path.join(os.path.dirname(__file__), 'model_kmeans.pkl')
    with open(model_path, 'wb') as f:
        pickle.dump(kmeans, f)
        
    cursor.execute("""
        UPDATE status_model 
        SET is_trained = 1, tanggal_training = %s, jumlah_sampel = %s 
        WHERE id = 1
    """, (datetime.now(), len(df)))
    
    conn.commit()
    cursor.close()
    conn.close()
    print("Success_Train")

if __name__ == "__main__":
    main()