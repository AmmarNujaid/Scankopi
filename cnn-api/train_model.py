import json
from pathlib import Path

import tensorflow as tf
import numpy as np

from sklearn.utils.class_weight import compute_class_weight
from sklearn.metrics import classification_report


# ==========================================
# 1. KONFIGURASI
# ==========================================

BASE_DIR = Path(__file__).resolve().parent
DATASET_DIR = BASE_DIR / "dataset" / "processed"
MODEL_DIR = BASE_DIR / "models"

MODEL_DIR.mkdir(parents=True, exist_ok=True)

MODEL_PATH = MODEL_DIR / "scankopi_cnn_light.keras"
LABELS_PATH = MODEL_DIR / "class_labels.json"

IMAGE_SIZE = (128, 128)
BATCH_SIZE = 16
EPOCHS = 10
SEED = 42

CLASS_NAMES = ["Cercospora", "Phoma", "Rust"]

# Batasi penggunaan thread CPU
tf.config.threading.set_intra_op_parallelism_threads(2)
tf.config.threading.set_inter_op_parallelism_threads(2)

print("=" * 60)
print("TRAINING MODEL CNN SCANKOPI - LIGHT VERSION")
print("=" * 60)

print("TensorFlow:", tf.__version__)
print("Image size:", IMAGE_SIZE)
print("Batch size:", BATCH_SIZE)
print("Epoch maksimal:", EPOCHS)
print("Kelas:", CLASS_NAMES)


# ==========================================
# 2. MEMUAT DATASET
# ==========================================

train_dir = DATASET_DIR / "train"
val_dir = DATASET_DIR / "validation"
test_dir = DATASET_DIR / "test"

for folder in [train_dir, val_dir, test_dir]:
    if not folder.exists():
        raise FileNotFoundError(
            f"Folder dataset tidak ditemukan: {folder}"
        )

train_ds = tf.keras.utils.image_dataset_from_directory(
    train_dir,
    image_size=IMAGE_SIZE,
    batch_size=BATCH_SIZE,
    label_mode="int",
    class_names=CLASS_NAMES,
    shuffle=True,
    seed=SEED
)

val_ds = tf.keras.utils.image_dataset_from_directory(
    val_dir,
    image_size=IMAGE_SIZE,
    batch_size=BATCH_SIZE,
    label_mode="int",
    class_names=CLASS_NAMES,
    shuffle=False
)

test_ds = tf.keras.utils.image_dataset_from_directory(
    test_dir,
    image_size=IMAGE_SIZE,
    batch_size=BATCH_SIZE,
    label_mode="int",
    class_names=CLASS_NAMES,
    shuffle=False
)

print("\nUrutan kelas:", train_ds.class_names)


# ==========================================
# 3. MENGHITUNG CLASS WEIGHTS
# ==========================================

class_counts = []

for class_name in CLASS_NAMES:
    count = len([
        file for file in (train_dir / class_name).iterdir()
        if file.is_file() and file.suffix.lower() in
        [".jpg", ".jpeg", ".png", ".bmp"]
    ])
    class_counts.append(count)

weights = compute_class_weight(
    class_weight="balanced",
    classes=np.arange(len(CLASS_NAMES)),
    y=np.concatenate([
        np.full(count, index)
        for index, count in enumerate(class_counts)
    ])
)

class_weights = {
    index: float(weight)
    for index, weight in enumerate(weights)
}

print("\nJumlah gambar training:")

for name, count in zip(CLASS_NAMES, class_counts):
    print(f"{name}: {count}")

print("\nClass weights:", class_weights)


# ==========================================
# 4. OPTIMASI DATASET
# ==========================================

options = tf.data.Options()
options.threading.private_threadpool_size = 2
options.threading.max_intra_op_parallelism = 1

train_ds = train_ds.with_options(options).prefetch(1)
val_ds = val_ds.with_options(options).prefetch(1)
test_ds = test_ds.with_options(options).prefetch(1)


# ==========================================
# 5. DATA AUGMENTATION
# ==========================================

data_augmentation = tf.keras.Sequential([
    tf.keras.layers.RandomFlip("horizontal"),
    tf.keras.layers.RandomRotation(0.05),
], name="data_augmentation")


# ==========================================
# 6. MEMBANGUN MODEL CNN RINGAN
# ==========================================

model = tf.keras.Sequential([
    tf.keras.layers.Input(shape=(128, 128, 3)),

    data_augmentation,
    tf.keras.layers.Rescaling(1.0 / 255),

    # Blok CNN 1
    tf.keras.layers.Conv2D(
        16, (3, 3), activation="relu", padding="same"
    ),
    tf.keras.layers.MaxPooling2D((2, 2)),

    # Blok CNN 2
    tf.keras.layers.Conv2D(
        32, (3, 3), activation="relu", padding="same"
    ),
    tf.keras.layers.MaxPooling2D((2, 2)),

    # Blok CNN 3
    tf.keras.layers.Conv2D(
        64, (3, 3), activation="relu", padding="same"
    ),
    tf.keras.layers.MaxPooling2D((2, 2)),

    tf.keras.layers.GlobalAveragePooling2D(),

    tf.keras.layers.Dense(64, activation="relu"),
    tf.keras.layers.Dropout(0.3),

    tf.keras.layers.Dense(
        len(CLASS_NAMES),
        activation="softmax"
    )
], name="ScanKopi_CNN_Light")


# ==========================================
# 7. COMPILING MODEL
# ==========================================

model.compile(
    optimizer=tf.keras.optimizers.Adam(
        learning_rate=0.001
    ),
    loss="sparse_categorical_crossentropy",
    metrics=["accuracy"]
)

model.summary()


# ==========================================
# 8. CALLBACKS
# ==========================================

callbacks = [
    tf.keras.callbacks.ModelCheckpoint(
        filepath=str(MODEL_PATH),
        monitor="val_accuracy",
        save_best_only=True,
        mode="max",
        verbose=1
    ),

    tf.keras.callbacks.EarlyStopping(
        monitor="val_loss",
        patience=3,
        restore_best_weights=True,
        verbose=1
    ),

    tf.keras.callbacks.ReduceLROnPlateau(
        monitor="val_loss",
        factor=0.5,
        patience=2,
        min_lr=0.00001,
        verbose=1
    )
]


# ==========================================
# 9. TRAINING MODEL
# ==========================================

print("\nMemulai proses training...\n")

history = model.fit(
    train_ds,
    validation_data=val_ds,
    epochs=EPOCHS,
    class_weight=class_weights,
    callbacks=callbacks
)


# ==========================================
# 10. EVALUASI DATA TESTING
# ==========================================

print("\n" + "=" * 60)
print("EVALUASI MODEL DENGAN DATA TESTING")
print("=" * 60)

best_model = tf.keras.models.load_model(MODEL_PATH)

test_loss, test_accuracy = best_model.evaluate(test_ds)

print(f"\nTest Loss     : {test_loss:.4f}")
print(f"Test Accuracy : {test_accuracy * 100:.2f}%")


# ==========================================
# 11. CLASSIFICATION REPORT
# ==========================================

y_true = np.concatenate([
    labels.numpy()
    for _, labels in test_ds
])

predictions = best_model.predict(test_ds)
y_pred = np.argmax(predictions, axis=1)

print("\nClassification Report:")

print(
    classification_report(
        y_true,
        y_pred,
        target_names=CLASS_NAMES,
        digits=4
    )
)


# ==========================================
# 12. SIMPAN LABEL KELAS
# ==========================================

with open(LABELS_PATH, "w", encoding="utf-8") as file:
    json.dump(CLASS_NAMES, file, indent=4)

print("\n" + "=" * 60)
print("TRAINING SELESAI")
print("=" * 60)

print("Model tersimpan :", MODEL_PATH)
print("Label tersimpan :", LABELS_PATH)

print("=" * 60)
