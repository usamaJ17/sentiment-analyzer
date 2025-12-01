FROM python:3.11-slim

WORKDIR /app

# Install system dependencies (optional, but good practice for slim images)
# gcc and python3-dev are sometimes needed for building python packages
RUN apt-get update && apt-get install -y \
    gcc \
    && rm -rf /var/lib/apt/lists/*

# Install dependencies
COPY requirements.txt .
# The --no-cache-dir keeps the image small by removing temporary cache files
RUN pip install --no-cache-dir -r requirements.txt

# Copy the app code
COPY app.py .

# Expose the API port
EXPOSE 5000

# Start the server
CMD ["python", "app.py"]