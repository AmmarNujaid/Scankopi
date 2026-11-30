from pathlib import Path
from sklearn.model_selection import train_test_split
import shutil

# ==========================================
# KONFIGURASI DATASET
# ==========================================

# Lokasi dataset asli di Downloads
SOURCE_PATH = Path.home() / "Downloads" / "Dataset Kopi"

# Lokasi hasil pembagian dataset
OUTPUT_PATH = Path(__file__).resolve().parent / "dataset" / "processed"

# Nama kelas dan lokasi folder sumber
CLASSES = {
    "Cercospora": Path("Cerscospora-20210326T085017Z-001") / "Cerscospora",
    "Rust": Path("Leaf rust-20210326T083416Z-001") / "Leaf rust",
    "Phoma": Path("Phoma-20210326T082051Z-001") / "Phoma",
}

IMAGE_EXTENSIONS = {
    ".jpg", ".jpeg", ".png", ".bmp", ".webp"
}

RANDOM_STATE = 42


# ==========================================
# FUNGSI PEMBAGIAN DATASET
# ==========================================

def split_dataset():

    print("=" * 55)
    print("PEMBAGIAN DATASET SCANKOPI")
    print("=" * 55)

    # Pastikan folder sumber tersedia
    if not SOURCE_PATH.exists():
        print("ERROR: Folder dataset sumber tidak ditemukan!")
        return

    # Cegah hasil sebelumnya tertimpa atau tercampur
    if OUTPUT_PATH.exists() and any(OUTPUT_PATH.iterdir()):
        print("\nERROR: Folder processed tidak kosong!")
        print("Periksa hasil pembagian sebelumnya terlebih dahulu.")
        print("Jangan jalankan ulang sebelum folder hasil diamankan.")
        return

    total_all = 0

    # Buat folder train, validation, dan test
    for split in ["train", "validation", "test"]:
        (OUTPUT_PATH / split).mkdir(parents=True, exist_ok=True)

    # Proses masing-masing kelas
    for class_name, relative_path in CLASSES.items():

        print(f"\nMemproses kelas: {class_name}")
        print("-" * 45)

        source_folder = SOURCE_PATH / relative_path

        if not source_folder.exists():
            print(f"ERROR: Folder tidak ditemukan: {source_folder}")
            return

        # Ambil seluruh file gambar
        images = [
            file for file in source_folder.rglob("*")
            if file.is_file()
            and file.suffix.lower() in IMAGE_EXTENSIONS
        ]

        if len(images) < 3:
            print("ERROR: Jumlah gambar tidak mencukupi!")
            return

        # Acak dan bagi menjadi 70% train, 30% sisa
        train_files, remaining_files = train_test_split(
            images,
            test_size=0.30,
            random_state=RANDOM_STATE
        )

        # Bagi sisa menjadi 15% validation dan 15% test
        val_files, test_files = train_test_split(
            remaining_files,
            test_size=0.50,
            random_state=RANDOM_STATE
        )

        splits = {
            "train": train_files,
            "validation": val_files,
            "test": test_files
        }

        # Salin gambar ke folder tujuan
        for split_name, files in splits.items():

            destination = OUTPUT_PATH / split_name / class_name
            destination.mkdir(parents=True, exist_ok=True)

            for index, source_file in enumerate(files):
                new_name = f"{class_name}_{index:05d}{source_file.suffix.lower()}"

                shutil.copy2(
                    source_file,
                    destination / new_name
                )

        # Tampilkan hasil pembagian
        print(f"Total gambar : {len(images)}")
        print(f"Training     : {len(train_files)}")
        print(f"Validation   : {len(val_files)}")
        print(f"Testing      : {len(test_files)}")

        total_all += len(images)

    # Ringkasan akhir
    print("\n" + "=" * 55)
    print("PEMBAGIAN DATASET SELESAI")
    print("=" * 55)
    print(f"Total seluruh gambar: {total_all}")
    print(f"Lokasi hasil: {OUTPUT_PATH}")
    print("=" * 55)


# ==========================================
# PROGRAM UTAMA
# ==========================================

if __name__ == "__main__":
    split_dataset()
