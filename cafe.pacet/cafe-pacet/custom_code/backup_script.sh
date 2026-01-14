#!/bin/bash
# Random Bash Script with Mixed Styles
# Written by different sysadmins over time
# Demonstrates various shell scripting habits

# Some use all caps for variables
SCRIPT_NAME="cafe_backup.sh"
VERSION="1.2.0"

# Others use lowercase
script_dir=$(dirname "$0")
current_date=$(date +%Y%m%d_%H%M%S)

# Function with different styles
backup_database() {
    # Some add lots of comments
    echo "Starting database backup..."

    # Mixed quote usage
    backup_file="cafe_backup_${current_date}.sql"

    # Some use full paths
    /usr/bin/mysqldump -u root -p cafe_pos > "$backup_file"

    # Check if backup succeeded
    if [ $? -eq 0 ]; then
        echo "Backup completed: $backup_file"
        return 0
    else
        echo "Backup failed!"
        return 1
    fi
}

# Another function with different brace style
compress_files() {
    echo "Compressing backup files..."

    # Some use variables without quotes
    tar -czf backup_${current_date}.tar.gz *.sql

    # Others are more careful
    if [[ -f "backup_${current_date}.tar.gz" ]]; then
        echo "Compression successful"
        # Clean up sql files
        rm *.sql
    else
        echo "Compression failed"
    fi
}

# Function with unusual formatting
cleanup_old_backups   (   )   {
    # Some add extra spaces
    echo   "Cleaning up old backups..."

    # Find and delete files older than 30 days
    find . -name "backup_*.tar.gz" -mtime +30 -delete

    # Count remaining files
    file_count=$(ls backup_*.tar.gz 2>/dev/null | wc -l)
    echo "Remaining backup files: $file_count"
}

# Main script logic
echo "========================================="
echo "   Cafe POS Backup Script v$VERSION"
echo "========================================="

# Some use getopts, others positional parameters
if [[ $# -gt 0 && $1 == "--dry-run" ]]; then
    echo "DRY RUN MODE - No actual backup will be performed"
    DRY_RUN=true
else
    DRY_RUN=false
fi

# Conditional with different styles
if $DRY_RUN; then
    echo "Would backup database..."
    echo "Would compress files..."
    echo "Would cleanup old backups..."
else
    # Actual execution
    if backup_database; then
        compress_files
        cleanup_old_backups
        echo "All operations completed successfully!"
    else
        echo "Backup failed - aborting other operations"
        exit 1
    fi
fi

# Some scripts end with ASCII art
cat << 'EOF'
   _____
  /     \
 |  O O  |
 |   ^    |
 |  ---   |
  \_____/
   Backup Complete!
EOF

# Exit with different styles
exit 0

# Some developers add random comments at the end
# TODO: Add email notifications
# FIXME: Handle database connection errors
# HACK: This works but could be improved