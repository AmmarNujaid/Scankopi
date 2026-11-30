import json
from pathlib import Path

import numpy as np
import tensorflow as tf

from flask import Flask, request, jsonify
from flask_cors import CORS
from PIL import Image, ImageOps, UnidentifiedImageError


# ==========================================
# 1. KONFIGURASI
# ==========================================

BASE_DIR = Path(__file__).resolve().parent
MODEL_DIR = BASE_DIR / "models"

MODEL_PATH = MODEL_DIR / "scankopi_cnn.keras"
LABELS_PATH = MODEL_DIR / "class_labels.json"

IMAGE_SIZE = (224, 224)
ALLOWED_EXTENSIONS = {"jpg", "jpeg", "png", "bmp", "webp"}

app = Flask(__name__)
CORS(app)

# Batas ukuran gambar 5 MB, disamakan dengan Laravel
app.config["MAX_CONTENT_LENGTH"] = 5 * 1024 * 1024


# ==========================================
# 2. MEMUAT MODEL DAN LABEL
# ==========================================

if not MODEL_PATH.exists():
    raise FileNotFoundError(f"Model tidak ditemukan: {MODEL_PATH}")

if not LABELS_PATH.exists():
    raise FileNotFoundError(f"Label tidak ditemukan: {LABELS_PATH}")

print("Memuat model ScanKopi MobileNetV2...")

model = tf.keras.models.load_model(
    MODEL_PATH,
    compile=False
)

with open(LABELS_PATH, "r", encoding="utf-8") as file:
    CLASS_NAMES = json.load(file)

if not isinstance(CLASS_NAMES, list) or len(CLASS_NAMES) != 3:
    raise ValueError("Label harus berisi tepat 3 kelas.")

if model.output_shape[-1] != len(CLASS_NAMES):
    raise ValueError(
        "Jumlah output model tidak sesuai dengan jumlah label kelas."
    )

print("Model berhasil dimuat!")
print("Urutan kelas:", CLASS_NAMES)
print("Ukuran input:", IMAGE_SIZE)


# ==========================================
# 3. PREPROCESSING GAMBAR
# ==========================================

def preprocess_image(image_file):
    image = Image.open(image_file)

    # Memperbaiki orientasi berdasarkan metadata gambar
    image = ImageOps.exif_transpose(image)

    # Mengubah gambar menjadi RGB
    image = image.convert("RGB")

    # Resize sesuai input MobileNetV2
    image = image.resize(IMAGE_SIZE)

    image_array = np.asarray(image, dtype=np.float32)

    # Preprocessing HARUS sama dengan training Google Colab
    image_array = tf.keras.applications.mobilenet_v2.preprocess_input(
        image_array
    )

    # Menambahkan dimensi batch
    image_array = np.expand_dims(image_array, axis=0)

    return image_array


# ==========================================
# 4. ROUTE UTAMA
# ==========================================

@app.route("/", methods=["GET"])
def home():
    return jsonify({
        "success": True,
        "message": "ScanKopi CNN API aktif",
        "model": "MobileNetV2",
        "classes": CLASS_NAMES,
        "image_size": IMAGE_SIZE
    })


# ==========================================
# 5. ROUTE PREDIKSI
# ==========================================

@app.route("/predict", methods=["POST"])
def predict():

    if "image" not in request.files:
        return jsonify({
            "success": False,
            "message": "Gambar tidak ditemukan. Gunakan field 'image'."
        }), 400

    image_file = request.files["image"]

    if image_file.filename == "":
        return jsonify({
            "success": False,
            "message": "Tidak ada gambar yang dipilih."
        }), 400

    extension = Path(image_file.filename).suffix.lower().lstrip(".")

    if extension not in ALLOWED_EXTENSIONS:
        return jsonify({
            "success": False,
            "message": "Format gambar tidak didukung."
        }), 400

    try:
        image_array = preprocess_image(image_file)

        predictions = model.predict(image_array, verbose=0)

        predicted_index = int(np.argmax(predictions[0]))
        predicted_label = CLASS_NAMES[predicted_index]

        confidence = float(predictions[0][predicted_index]) * 100

        probabilities = {
            CLASS_NAMES[index]: round(float(score) * 100, 2)
            for index, score in enumerate(predictions[0])
        }

        return jsonify({
            "success": True,
            "predicted_label": predicted_label,
            "confidence": round(confidence, 2),
            "probabilities": probabilities
        }), 200

    except (UnidentifiedImageError, OSError):
        return jsonify({
            "success": False,
            "message": "File yang dikirim bukan gambar yang valid."
        }), 400

    except Exception as error:
        app.logger.exception("Kesalahan saat melakukan prediksi.")

        return jsonify({
            "success": False,
            "message": "Gagal memproses gambar.",
            "error": str(error)
        }), 500


# ==========================================
# 6. PENANGANAN ERROR
# ==========================================

@app.errorhandler(413)
def file_too_large(error):
    return jsonify({
        "success": False,
        "message": "Ukuran gambar maksimal 5 MB."
    }), 413


# ==========================================
# 7. MENJALANKAN SERVER
# ==========================================

if __name__ == "__main__":
    app.run(
        host="127.0.0.1",
        port=5000,
        debug=False
    )
