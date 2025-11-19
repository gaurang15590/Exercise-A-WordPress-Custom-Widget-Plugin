# How to Create ZIP File

## Windows (Using PowerShell)

Open PowerShell in the plugins directory and run:

```powershell
Compress-Archive -Path "team-member-card-widget" -DestinationPath "team-member-card-widget.zip"
```

Or navigate to the parent folder and run:

```powershell
cd d:\xampp\htdocs\exercise-a\wp-content\plugins
Compress-Archive -Path "team-member-card-widget" -DestinationPath "team-member-card-widget.zip"
```

## Windows (Using File Explorer)

1. Navigate to `d:\xampp\htdocs\exercise-a\wp-content\plugins\`
2. Right-click on `team-member-card-widget` folder
3. Select "Send to" > "Compressed (zipped) folder"
4. Rename to `team-member-card-widget.zip`

## Windows (Using 7-Zip or WinRAR)

1. Right-click on `team-member-card-widget` folder
2. Select "7-Zip" or "WinRAR" > "Add to archive"
3. Choose ZIP format
4. Name it `team-member-card-widget.zip`

## Via Command Line (in PowerShell)

```powershell
# Navigate to the plugins directory
cd d:\xampp\htdocs\exercise-a\wp-content\plugins

# Create the ZIP file
Compress-Archive -Path .\team-member-card-widget\* -DestinationPath .\team-member-card-widget.zip -Force
```

## What's Included in the ZIP

The ZIP file will contain:
- team-member-card-widget.php (main plugin file)
- widgets/ (folder with widget class)
- assets/ (folder with CSS)
- README.md (full documentation)
- QUICK-START.md (quick guide)
- IMPLEMENTATION-NOTES.md (code details)

## Upload to WordPress

Once you have the ZIP file:
1. Go to WordPress Admin > Plugins > Add New
2. Click "Upload Plugin"
3. Choose your ZIP file
4. Click "Install Now"
5. Click "Activate Plugin"

Done! ✅
