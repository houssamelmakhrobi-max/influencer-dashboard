# Influencer Dashboard — Setup Guide

## Quick Start

```bash
cd influencer-dashboard
php artisan serve
# Visit http://localhost:8000
```

---

## Google Drive Integration Setup

To enable automatic video uploads to Google Drive:

### 1. Create a Google Cloud Project
- Go to https://console.cloud.google.com
- Create a new project (e.g. "Influencer Dashboard")

### 2. Enable Google Drive API
- In your project, go to **APIs & Services → Library**
- Search and enable **Google Drive API**

### 3. Create a Service Account
- Go to **APIs & Services → Credentials**
- Click **Create Credentials → Service Account**
- Give it a name, click Create
- Download the **JSON key file** (keep it secret!)

### 4. Set up a Root Drive Folder (optional)
- Create a folder in Google Drive named "Influencer Dashboard"
- Right-click → Share → share with your service account email
- Copy the folder ID from the URL: `drive.google.com/drive/folders/FOLDER_ID_HERE`

### 5. Configure .env
```env
GOOGLE_CREDENTIALS_PATH=/absolute/path/to/service-account.json
GOOGLE_DRIVE_ROOT_FOLDER_ID=your_folder_id_here
```

### Folder Structure in Drive
When configured, the app automatically creates:
```
📁 Influencer Dashboard (root)
  📁 Sarah Johnson
    📁 Spring Collection 2025
      📄 2025-03-01_Unboxing_Review.mp4
      📄 2025-03-15_GRWM_Brand.mp4
  📁 Mike Chen
    📁 January Monthly
      📄 2025-01-10_Workout_Collab.mp4
```

---

## Metrics Explained

| Metric | Formula | Meaning |
|--------|---------|---------|
| **CPM** | (Budget / Views) × 1000 | Cost per 1,000 views |
| **CPV** | Budget / Views | Cost per individual view |
| **ROI Score** | Views / Budget | Views generated per $ spent |

### Performance Labels (based on CPM)
- 🟢 **Excellent** — CPM < $3
- 🔵 **Good** — CPM $3–$6
- 🟡 **Average** — CPM $6–$10
- 🔴 **Below Average** — CPM > $10

---

## How to Use

### Adding a Creator
1. Go to **Creators** page
2. Click **Add Creator**
3. Fill in name, platform, niche, contact info
4. A Google Drive folder is automatically created

### Adding a Project/Folder
1. Click a creator's **Open** button
2. Click **New Project/Folder**
3. Enter the name, budget paid, and dates
4. A sub-folder is created in Drive under the creator's folder

### Adding Videos
1. Inside a creator page, find the project
2. Click **Add Video to this Project**
3. Enter video title, views, likes, etc.
4. Optionally upload the video file — it uploads to Drive automatically
5. A toast notification confirms: **"✓ Video Added to Drive!"**

### Editing Any Data
- Use the **edit (pencil) icon** on any creator, project, or video
- All data (views, budget, info) can be updated at any time

### Metrics Board
- Go to **Metrics Board** from the sidebar
- See all creators ranked by views, CPM, ROI
- Filter by platform, search by name
- Bar charts show views and CPM comparison
