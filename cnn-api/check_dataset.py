from pathlib import Path
from PIL import Image

# ==========================================
# KONFIGURASI LOKASI DATASET
# ==========================================

DATASET_PATH = Path.home() / "Downloads" / "Dataset Kopi"

# Tiga kelas penyakit kopi ScanKopi
CLASSES = {
    "Cercospora": Path("Cerscospora-20210326T085017Z-001") / "Cerscospora",
    "Rust": Path("Leaf rust-20210326T083416Z-001") / "Leaf rust",
    "Phoma": Path("Phoma-20210326T082051Z-001") / "Phoma",
}

IMAGE_EXTENSIONS = {
    ".jpg",
    ".jpeg",
    ".png",
    ".bmp",
    ".webp"
}


# ==========================================
# FUNGSI PEMERIKSAAN DATASET
# ==========================================

def check_dataset():

    print("=" * 55)
    print("PEMERIKSAAN DATASET SCANKOPI")
    print("=" * 55)

    print(f"\nLokasi dataset: {DATASET_PATH}")

    if not DATASET_PATH.exists():
        print("\nERROR: Folder Dataset Kopi tidak ditemukan!")
        return

    total_valid = 0
    total_invalid = 0

    for class_name, relative_path in CLASSES.items():

        folder = DATASET_PATH / relative_path

        print("\n" + "-" * 55)
        print(f"KELAS: {class_name}")
        print("-" * 55)

        if not folder.exists():
            print(f"Folder tidak ditemukan: {folder}")
            continue

        image_files = [
            file for file in folder.rglob("*")
            if file.is_file()
            and file.suffix.lower() in IMAGE_EXTENSIONS
        ]

        valid = 0
        invalid = 0

        for file in image_files:
            try:
                with Image.open(file) as img:
                    img.verify()

                valid += 1

            except Exception:
                invalid += 1
                print(f"Gambar rusak: {file.name}")

        print(f"Total gambar : {len(image_files)}")
        print(f"Gambar valid : {valid}")
        print(f"Gambar rusak : {invalid}")

        total_valid += valid
        total_invalid += invalid

    # ======================================
    # RINGKASAN
    # ======================================

    print("\n" + "=" * 55)
    print("RINGKASAN DATASET SCANKOPI")
    print("=" * 55)

    print(f"Total gambar valid : {total_valid}")
    print(f"Total gambar rusak : {total_invalid}")

    print("=" * 55)
    print("PEMERIKSAAN SELESAI")
    print("=" * 55)


# ==========================================
# PROGRAM UTAMA
# ==========================================

if __name__ == "__main__":
    check_dataset()
