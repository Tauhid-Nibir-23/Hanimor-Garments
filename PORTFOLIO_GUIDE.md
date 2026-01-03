# Portfolio Samples Admin Guide

## Overview
The Portfolio Samples admin section allows you to manage the custom order portfolio that displays on the order.php page. This section shows your completed work to potential customers.

## Accessing Portfolio Management

1. Log in to the Admin Dashboard
2. Click on **"Portfolio Samples"** card (shows count of existing samples)
3. Or use the **"Portfolio Samples"** button in the quick actions section

## Adding a New Portfolio Sample

### Step 1: Click "+ Add New Sample"
This will open a form with the following fields:

### Step 2: Fill in the Form

| Field | Required | Description |
|-------|----------|-------------|
| Company/Client Name | Yes | Name of the company or client for this order |
| Fabric Type | Yes | Type of fabric used (e.g., Cotton, Polyester, CVC) |
| Quantity | Yes | Number of units produced (minimum 200) |
| Turnaround Days | Yes | How many days this order took to complete |
| Colors/Variations | No | Available color options for this design |
| Design Description | No | Details about the design, printing method, customization |
| Portfolio Image | Yes | Upload a photo of the finished product |

### Step 3: Upload Image
- Click **"Choose File"** to select an image
- Supported formats: JPG, PNG, GIF, WebP
- Maximum file size: 5MB
- You'll see a preview after selecting

### Step 4: Save
Click **"Save Sample"** to add the portfolio item

---

## Editing a Portfolio Sample

1. Find the sample in the table
2. Click the **"Edit"** button
3. The form will populate with existing data
4. You can see the current image preview
5. To replace the image, select a new file
6. Click **"Save Sample"** to update

---

## Deleting a Portfolio Sample

1. Find the sample in the table
2. Click the **"Delete"** button
3. Confirm when prompted
4. The sample will be removed

---

## What Customers See

When customers visit `/order.php`, they will see:

✅ Portfolio grid showing your completed samples
✅ Fabric type label under each image
✅ Hover effect with "View Details" button
✅ Modal popup showing:
   - Company/Client name
   - Fabric type
   - Quantity produced
   - Design description
   - Colors available
   - Turnaround time

**Note:** Pricing is NOT shown to customers

---

## Tips for Best Results

📸 **Image Quality**: Use clear, well-lit photos of the finished products
🎯 **Descriptions**: Write compelling descriptions that highlight unique features
⏱️ **Turnaround Time**: Be realistic about production timelines
🎨 **Variety**: Show a mix of different fabric types and designs
🔄 **Keep Updated**: Add new samples as you complete orders

---

## Troubleshooting

### Images Not Displaying

If portfolio images aren't showing:

1. Check the file path is correct: `images/portfolio/[filename]`
2. Ensure the image file actually exists
3. Try uploading a different image format
4. Clear your browser cache and refresh

### Upload Fails

- File too large? Max is 5MB
- Wrong format? Use JPG, PNG, GIF, or WebP
- Browser issue? Try a different browser or clear cache

### Table Not Showing

- Portfolio samples table requires database table to exist
- If you see a warning, follow the instructions to create the table
- Run the SQL command in phpMyAdmin

---

## Database Location

Images are stored in: `/images/portfolio/`
Database records: `portfolio_samples` table in `hanimor_db`
